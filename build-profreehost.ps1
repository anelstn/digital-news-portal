# Build ProFreeHost packages (same structure as Mood Journal)
$ErrorActionPreference = 'Stop'
$root = $PSScriptRoot
$out = Join-Path $root 'deploy_profreehost'
$core = Join-Path $out 'core'
$tpl = Join-Path $root 'profreehost_templates'

Write-Host '=== Database export ===' -ForegroundColor Cyan
Push-Location $root
php artisan migrate:fresh --seed --force | Out-Null
Pop-Location
New-Item -ItemType Directory -Force -Path $out | Out-Null
& c:\xampp\mysql\bin\mysqldump.exe -u root news_portal --routines --triggers | Out-File (Join-Path $out 'profreehost_database.sql') -Encoding utf8

Write-Host '=== Build deploy_profreehost folder ===' -ForegroundColor Cyan
if (Test-Path $core) { Remove-Item $core -Recurse -Force }
New-Item -ItemType Directory -Force -Path $core, (Join-Path $out 'css'), (Join-Path $out 'storage') | Out-Null

$coreItems = @('app','bootstrap','config','database','lang','resources','routes','artisan','composer.json','composer.lock')
foreach ($item in $coreItems) {
    Copy-Item (Join-Path $root $item) (Join-Path $core $item) -Recurse -Force
}
Remove-Item (Join-Path $core 'bootstrap\cache\*.php') -Force -ErrorAction SilentlyContinue
robocopy (Join-Path $root 'storage') (Join-Path $core 'storage') /E /XD cache logs framework\cache framework\sessions framework\views /XF *.log /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null
@('storage\framework\cache\data','storage\framework\sessions','storage\framework\views','storage\logs','storage\app\public') | ForEach-Object {
    New-Item -ItemType Directory -Force -Path (Join-Path $core $_) | Out-Null
}

robocopy (Join-Path $root 'vendor') (Join-Path $core 'vendor') /E /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null

Copy-Item (Join-Path $root 'public\.htaccess') (Join-Path $out '.htaccess') -Force
Copy-Item (Join-Path $root 'public\robots.txt') (Join-Path $out 'robots.txt') -Force -ErrorAction SilentlyContinue
New-Item -ItemType Directory -Force -Path (Join-Path $out 'css') | Out-Null
Copy-Item (Join-Path $root 'public\css\*') (Join-Path $out 'css') -Recurse -Force
Copy-Item (Join-Path $tpl 'index.php') (Join-Path $out 'index.php') -Force
Copy-Item (Join-Path $tpl 'run-setup.php') (Join-Path $out 'run-setup.php') -Force
Copy-Item (Join-Path $tpl 'core.env') (Join-Path $core '.env') -Force
Copy-Item (Join-Path $tpl 'core.htaccess') (Join-Path $core '.htaccess') -Force
Get-ChildItem $tpl -Filter '*.txt' | ForEach-Object { Copy-Item $_.FullName (Join-Path $out $_.Name) -Force }
Copy-Item (Join-Path $tpl 'CHECKLIST.txt') (Join-Path $out 'CHECKLIST.txt') -Force

Write-Host '=== Create ZIP files ===' -ForegroundColor Cyan
$zipDir = Join-Path $env:TEMP ('np_deploy_' + [guid]::NewGuid().ToString())
New-Item -ItemType Directory -Force -Path $zipDir | Out-Null

function Copy-VendorSubset($names, $dest) {
    New-Item -ItemType Directory -Force -Path (Join-Path $dest 'core\vendor') | Out-Null
    foreach ($name in $names) {
        $src = Join-Path $core "vendor\$name"
        if (Test-Path $src) {
            Copy-Item $src (Join-Path $dest "core\vendor\$name") -Recurse -Force
        }
    }
}

$vendorBase = @('bin','brick','carbonphp','composer','dflydev','doctrine','dragonmantank','egulias','fruitcake','graham-campbell','guzzlehttp','league','monolog','nesbot','nette','nikic','nunomaduro','phpoption','psr','ralouphie','ramsey','tijsverkoyen','vlucas','voku')
$vendorSymfony = @('symfony')
$vendorApi = @() # empty for news portal
$vendorLaravel = @('laravel')
$vendorRest = @('psy')

Remove-Item (Join-Path $out 'profreehost_part_*.zip') -Force -ErrorAction SilentlyContinue

# Part 01: core without vendor
$p1 = Join-Path $zipDir 'p1'
New-Item -ItemType Directory -Force -Path (Join-Path $p1 'core') | Out-Null
robocopy $core (Join-Path $p1 'core') /E /XD vendor /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null
tar -a -cf (Join-Path $out 'profreehost_part_01_core.zip') -C $p1 .
Remove-Item $p1 -Recurse -Force

# Part 02: public files
$p2 = Join-Path $zipDir 'p2'
New-Item -ItemType Directory -Force -Path $p2 | Out-Null
foreach ($name in @('index.php','run-setup.php','robots.txt','.htaccess')) {
    Copy-Item (Join-Path $out $name) (Join-Path $p2 $name) -Force -ErrorAction SilentlyContinue
}
Get-ChildItem $out -Filter '*.txt' -File | ForEach-Object { Copy-Item $_.FullName (Join-Path $p2 $_.Name) -Force }
Copy-Item (Join-Path $tpl 'CHECKLIST.txt') (Join-Path $p2 'CHECKLIST.txt') -Force
New-Item -ItemType Directory -Force -Path (Join-Path $p2 'css') | Out-Null
Copy-Item (Join-Path $root 'public\css\*') (Join-Path $p2 'css') -Recurse -Force
New-Item -ItemType Directory -Force -Path (Join-Path $p2 'storage') | Out-Null
tar -a -cf (Join-Path $out 'profreehost_part_02_public_vendor.zip') -C $p2 .
Remove-Item $p2 -Recurse -Force

# Part 03: vendor base
$p3 = Join-Path $zipDir 'p3'
Copy-VendorSubset $vendorBase $p3
Copy-Item (Join-Path $core 'vendor\autoload.php') (Join-Path $p3 'core\vendor\autoload.php') -Force
tar -a -cf (Join-Path $out 'profreehost_part_03_vendor_base.zip') -C $p3 .
Remove-Item $p3 -Recurse -Force

# Part 04: symfony
$p4 = Join-Path $zipDir 'p4'
Copy-VendorSubset $vendorSymfony $p4
tar -a -cf (Join-Path $out 'profreehost_part_04_vendor_symfony.zip') -C $p4 .
Remove-Item $p4 -Recurse -Force

# Part 05: api-platform placeholder (psysh for this project)
$p5 = Join-Path $zipDir 'p5'
Copy-VendorSubset @('psy') $p5
New-Item -ItemType Directory -Force -Path (Join-Path $p5 'core\vendor\_readme') | Out-Null
'News portal: api-platform not used. This archive contains psy package.' | Out-File (Join-Path $p5 'core\vendor\_readme\part05.txt')
tar -a -cf (Join-Path $out 'profreehost_part_05_vendor_api_platform.zip') -C $p5 .
Remove-Item $p5 -Recurse -Force

# Part 06: laravel
$p6 = Join-Path $zipDir 'p6'
Copy-VendorSubset $vendorLaravel $p6
tar -a -cf (Join-Path $out 'profreehost_part_06_vendor_laravel.zip') -C $p6 .
Remove-Item $p6 -Recurse -Force

# Part 07: rest (empty marker - all prod deps in 03-06)
$p7 = Join-Path $zipDir 'p7'
New-Item -ItemType Directory -Force -Path (Join-Path $p7 'core\vendor\_readme') | Out-Null
'Part 07 reserved. All vendor files are in parts 03-06.' | Out-File (Join-Path $p7 'core\vendor\_readme\part07.txt')
tar -a -cf (Join-Path $out 'profreehost_part_07_vendor_rest.zip') -C $p7 .
Remove-Item $p7 -Recurse -Force

Remove-Item $zipDir -Recurse -Force -ErrorAction SilentlyContinue

Write-Host ''
Write-Host 'READY! Files in:' $out -ForegroundColor Green
Get-ChildItem $out -File | ForEach-Object { Write-Host $_.Name ([math]::Round($_.Length/1MB,2)) 'MB' }
