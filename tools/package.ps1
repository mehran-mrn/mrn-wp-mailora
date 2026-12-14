param(
	[string]$Version = '1.0.2'
)

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
$dist = Join-Path $root 'dist'
$stageRoot = Join-Path ([System.IO.Path]::GetTempPath()) ('mrn-email-delivery-hub-' + [guid]::NewGuid().ToString('N'))
$stage = Join-Path $stageRoot 'mrn-email-delivery-hub'
$zip = Join-Path $dist "mrn-email-delivery-hub-$Version.zip"

New-Item -ItemType Directory -Force -Path $dist, $stage | Out-Null
try {
	$exclude = @('.git', '.github', '.gitignore', '.wordpress-org', 'dist', 'tests', 'tools', 'vendor', 'composer.json', 'composer.lock', 'phpcs.xml.dist', 'README.md')
	Get-ChildItem -LiteralPath $root -Force | Where-Object { $_.Name -notin $exclude } | ForEach-Object {
		Copy-Item -LiteralPath $_.FullName -Destination $stage -Recurse -Force
	}
	[System.IO.File]::Delete((Join-Path $stage 'assets/images/mailora-logo-source.png'))

	Add-Type -AssemblyName System.IO.Compression.FileSystem
	$stagedZip = Join-Path $stageRoot 'package.zip'
	[System.IO.Compression.ZipFile]::CreateFromDirectory($stage, $stagedZip, 'Optimal', $true)
	Move-Item -LiteralPath $stagedZip -Destination $zip -Force
}
finally {
	Remove-Item -LiteralPath $stageRoot -Recurse -Force
}

Write-Host "Package created: $zip" -ForegroundColor Green
