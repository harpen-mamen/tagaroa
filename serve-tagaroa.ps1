param(
    [ValidateRange(1, 65535)]
    [int] $Port = 8000
)

$php = 'C:\xampp62\php\php.exe'
$ini = 'C:\xampp62\php\php.ini'

if (-not (Test-Path -LiteralPath $php) -or -not (Test-Path -LiteralPath $ini)) {
    throw 'PHP XAMPP tidak ditemukan di C:\xampp62\php. Sesuaikan lokasi $php dan $ini pada skrip ini.'
}

Set-Location -LiteralPath (Join-Path $PSScriptRoot 'public')
& $php -c $ini -S "127.0.0.1:$Port" (Join-Path $PSScriptRoot 'vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php')
