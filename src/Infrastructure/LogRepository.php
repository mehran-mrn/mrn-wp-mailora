<?php
/**
 * Email log persistence and reporting.
 *
 * @package MRN\Mailora
 */

namespace MRN\Mailora\Infrastructure;

use MRN\Mailora\Core\Settings;
use MRN\Mailora\Mail\Message;
use MRN\Mailora\Mail\Result;

defined( 'ABSPATH' ) || exit;

final class LogRepository {
	public function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'mrn_mailora_logs';
	}

	public function record( Message $message, string $transport, Result $result, int $duration_ms ): void {
		$settings = new Settings();
		if ( ! $settings->get( 'logging', true ) ) {
			return;
		}

		global $wpdb;
		$preview    = $settings->get( 'log_content', false )
			? wp_trim_words( wp_strip_all_tags( $message->body ), 42, '…' )
			: '';
		$recipients = array_column( $message->recipients(), 'email' );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Insert into the plugin-owned delivery log table using explicit field formats.
			$this->table(),
			array(
				'status'       => $result->success ? 'sent' : 'failed',
				'transport'    => sanitize_key( $transport ),
				'recipients'   => implode( ', ', array_map( 'sanitize_email', $recipients ) ),
				'subject'      => sanitize_text_field( $message->subject ),
				'preview'      => sanitize_textarea_field( $preview ),
				'error'        => $result->success ? null : sanitize_textarea_field( $result->message ),
				'meta'         => wp_json_encode(
					array_filter(
						array(
							'remote_id'   => $result->remote_id,
							'details'     => $result->meta,
							'attachments' => count( $message->attachments ),
						)
					),
					JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
				),
				'duration_ms'  => max( 0, $duration_ms ),
				'initiated_by' => get_current_user_id(),
				'created_at'   => current_time( 'mysql', true ),
			),
			array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s' )
		);
	}

	/** @return array<int, object> */
	public function recent( int $limit = 30, string $status = '', string $search = '' ): array {
		global $wpdb;
		$status = in_array( $status, array( 'sent', 'failed' ), true ) ? $status : '';
		$like   = '%' . $wpdb->esc_like( $search ) . '%';
		return (array) $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Custom delivery log table; administrators need current results after each send.
			$wpdb->prepare(
				"SELECT * FROM %i WHERE (%s = '' OR status = %s) AND (%s = '' OR recipients LIKE %s OR subject LIKE %s) ORDER BY id DESC LIMIT %d",
				$this->table(),
				$status,
				$status,
				$search,
				$like,
				$like,
				min( 200, max( 1, $limit ) )
			)
		);
	}

	/** @return array<string, int|float> */
	public function stats(): array {
		global $wpdb;
		$row = $wpdb->get_row( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Current operational statistics from the plugin-owned log table.
			$wpdb->prepare(
				"SELECT
				COUNT(*) total,
				SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) sent,
				SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) failed,
				COALESCE(AVG(duration_ms), 0) average_ms
			FROM %i
			WHERE created_at >= %s",
				$this->table(),
				gmdate( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS )
			),
			ARRAY_A
		);
		return array(
			'total'      => (int) ( $row['total'] ?? 0 ),
			'sent'       => (int) ( $row['sent'] ?? 0 ),
			'failed'     => (int) ( $row['failed'] ?? 0 ),
			'average_ms' => round( (float) ( $row['average_ms'] ?? 0 ) ),
		);
	}

	public function cleanup(): void {
		global $wpdb;
		$days   = min( 365, max( 1, (int) ( new Settings() )->get( 'retention_days', 30 ) ) );
		$cutoff = gmdate( 'Y-m-d H:i:s', time() - DAY_IN_SECONDS * $days );
		$wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE created_at < %s', $this->table(), $cutoff ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Retention deletes expired rows from the plugin-owned table.
	}

	public function clear(): void {
		global $wpdb;
		$wpdb->query( $wpdb->prepare( 'TRUNCATE TABLE %i', $this->table() ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Explicit administrator action clears the plugin-owned log table.
	}
}
