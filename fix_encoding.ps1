# Corrige el doble-codificado UTF-8 (mojibake) a español puro en todos los archivos
# de vistas, helpers y assets que contienen caracteres mal interpretados.

$encoding = New-Object System.Text.UTF8Encoding($false) # UTF-8 sin BOM

function Repair-Text($text) {
    if ([string]::IsNullOrEmpty($text)) { return $text }

    # Si el texto ya está bien (contiene acentos normales), igual lo pasamos por el
    # mapa para corregir solo los fragmentos dañados.
    $map = @{
        'Ã¡'='á'; 'Ã©'='é'; 'Ã­'='í'; 'Ã³'='ó'; 'Ãº'='ú'; 'Ã'='ñ'
        'Ã‰'='É'; 'Ã'='Í'; 'Ã“'='Ó'; 'Ãš'='Ú'; 'Ã±'='Ñ'
        'Â¡'='¡'; 'Â¿'='¿'; 'Â°'='°'
        'â€”'='—'; 'â€“'='–'; 'â€™'='’'; 'â€œ'='“'; 'â€'='”'
        'Ã¼'='ü'; 'Ã¯'='ï'
    }
    foreach ($k in $map.Keys) { $text = $text.Replace($k, $map[$k]) }
    return $text
}

$targets = @()
$targets += Get-ChildItem -Path "app\views","app\controllers","app\Models","app\traits","helpers" -Recurse -Filter "*.php" -ErrorAction SilentlyContinue
$targets += Get-ChildItem -Path "assets\js","assets\css" -Recurse -Include "*.js","*.css" -ErrorAction SilentlyContinue

$modified = 0
foreach ($f in $targets) {
    $raw = [System.IO.File]::ReadAllText($f.FullName, $encoding)
    $fixed = Repair-Text $raw
    if ($fixed -ne $raw) {
        [System.IO.File]::WriteAllText($f.FullName, $fixed, $encoding)
        $modified++
        Write-Output "Corregido: $($f.FullName)"
    }
}
Write-Output "Total de archivos corregidos: $modified"
