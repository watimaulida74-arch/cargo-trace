Add-Type -AssemblyName System.Drawing

$width = 1600
$height = 1150
$bmp = New-Object System.Drawing.Bitmap $width, $height
$g = [System.Drawing.Graphics]::FromImage($bmp)

$g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit
$g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic

# Background
$bgBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(248, 250, 252)) # slate-50
$g.FillRectangle($bgBrush, 0, 0, $width, $height)

# Subtle background grid dots or border
$borderPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(203, 213, 225), 2)
$g.DrawRectangle($borderPen, 20, 20, $width - 40, $height - 40)

# Fonts
$fontTitle = New-Object System.Drawing.Font("Arial", 20, [System.Drawing.FontStyle]::Bold)
$fontSub = New-Object System.Drawing.Font("Arial", 11, [System.Drawing.FontStyle]::Regular)
$fontCardHeader = New-Object System.Drawing.Font("Arial", 12, [System.Drawing.FontStyle]::Bold)
$fontFieldBold = New-Object System.Drawing.Font("Arial", 9.5, [System.Drawing.FontStyle]::Bold)
$fontField = New-Object System.Drawing.Font("Arial", 9, [System.Drawing.FontStyle]::Regular)
$fontType = New-Object System.Drawing.Font("Consolas", 8.5, [System.Drawing.FontStyle]::Regular)
$fontRel = New-Object System.Drawing.Font("Arial", 9, [System.Drawing.FontStyle]::Bold)

# Title Banner
$brushBlack = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(15, 23, 42))
$brushSlate = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(100, 116, 139))
$g.DrawString("CARGOTRACE - ENTITY RELATIONSHIP DIAGRAM (ERD)", $fontTitle, $brushBlack, 50, 40)
$g.DrawString("Model Relasional 3NF: 8 Entitas Inti, Foreign Key Constraints, & Relasi Kardinalitas", $fontSub, $brushSlate, 52, 75)

# Function to draw an Entity Card
function Draw-TableCard($g, $x, $y, $w, $tableName, $fields, $headerColorHex) {
    $lineHeight = 22
    $headerHeight = 32
    $cardHeight = $headerHeight + ($fields.Count * $lineHeight) + 10
    
    # Card Shadow
    $shadowBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(20, 0, 0, 0))
    $g.FillRectangle($shadowBrush, $x + 4, $y + 4, $w, $cardHeight)
    
    # Card Background
    $cardBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $g.FillRectangle($cardBg, $x, $y, $w, $cardHeight)
    
    # Header Background
    $hdrColor = [System.Drawing.ColorTranslator]::FromHtml($headerColorHex)
    $hdrBrush = New-Object System.Drawing.SolidBrush ($hdrColor)
    $g.FillRectangle($hdrBrush, $x, $y, $w, $headerHeight)
    
    # Header Text
    $whiteBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $g.DrawString($tableName, $fontCardHeader, $whiteBrush, $x + 12, $y + 6)
    
    # Card Border
    $cPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(203, 213, 225), 1.5)
    $g.DrawRectangle($cPen, $x, $y, $w, $cardHeight)
    
    # Fields
    $curY = $y + $headerHeight + 6
    $fBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(30, 41, 59))
    $tBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(100, 116, 139))
    
    $pkBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(180, 83, 9)) # amber-700
    $fkBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(2, 132, 199)) # sky-600
    $ukBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(124, 58, 237)) # purple-600
    
    foreach ($f in $fields) {
        $keyTag = $f[0] # PK, FK, UK, or ""
        $fName = $f[1]
        $fType = $f[2]
        
        if ($keyTag -eq "PK") {
            $g.DrawString("PK", $fontFieldBold, $pkBrush, $x + 10, $curY)
        } elseif ($keyTag -eq "FK") {
            $g.DrawString("FK", $fontFieldBold, $fkBrush, $x + 10, $curY)
        } elseif ($keyTag -eq "UK") {
            $g.DrawString("UK", $fontFieldBold, $ukBrush, $x + 10, $curY)
        }
        
        $g.DrawString($fName, $fontField, $fBrush, $x + 38, $curY)
        
        # Measure type width
        $typeSize = $g.MeasureString($fType, $fontType)
        $g.DrawString($fType, $fontType, $tBrush, ($x + $w - $typeSize.Width - 10), $curY + 1)
        
        # Light line
        $divPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(241, 245, 249), 1)
        $g.DrawLine($divPen, $x + 8, $curY + $lineHeight - 2, $x + $w - 8, $curY + $lineHeight - 2)
        
        $curY += $lineHeight
    }
    
    return [PSCustomObject]@{ X = $x; Y = $y; Width = $w; Height = $cardHeight }
}

# Connector drawing helper
function Draw-Connector($g, $p1x, $p1y, $p2x, $p2y, $label, $colorHex) {
    $c = [System.Drawing.ColorTranslator]::FromHtml($colorHex)
    $pen = New-Object System.Drawing.Pen ($c, 2)
    $brush = New-Object System.Drawing.SolidBrush ($c)
    
    # Path
    if ($p1x -eq $p2x -or $p1y -eq $p2y) {
        $g.DrawLine($pen, $p1x, $p1y, $p2x, $p2y)
    } else {
        $midX = ($p1x + $p2x) / 2
        $g.DrawLine($pen, $p1x, $p1y, $midX, $p1y)
        $g.DrawLine($pen, $midX, $p1y, $midX, $p2y)
        $g.DrawLine($pen, $midX, $p2y, $p2x, $p2y)
    }
    
    # Small circle at target
    $g.FillEllipse($brush, $p2x - 4, $p2y - 4, 8, 8)
    
    # Label
    if ($label) {
        $lblX = ($p1x + $p2x) / 2 + 5
        $lblY = ($p1y + $p2y) / 2 - 8
        $bgLbl = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(240, 255, 255, 255))
        $g.FillRectangle($bgLbl, $lblX - 2, $lblY - 1, 35, 16)
        $g.DrawString($label, $fontRel, $brush, $lblX, $lblY)
    }
}

# Table Definitions
$usersFields = @(
    @("PK", "id", "BIGINT"),
    @("UK", "email", "VARCHAR(255)"),
    @("", "name", "VARCHAR(255)"),
    @("", "password", "VARCHAR(255)"),
    @("", "role", "ENUM('admin',...)"),
    @("", "company_name", "VARCHAR(255)"),
    @("", "created_at", "TIMESTAMP")
)

$auditFields = @(
    @("PK", "id", "BIGINT"),
    @("FK", "user_id", "BIGINT"),
    @("", "action", "VARCHAR(50)"),
    @("", "auditable_type", "VARCHAR(100)"),
    @("", "auditable_id", "BIGINT"),
    @("", "old_values", "JSON"),
    @("", "new_values", "JSON"),
    @("", "ip_address", "VARCHAR(45)"),
    @("", "created_at", "TIMESTAMP")
)

$carriersFields = @(
    @("PK", "id", "BIGINT"),
    @("UK", "scac_code", "VARCHAR(10)"),
    @("", "name", "VARCHAR(255)"),
    @("", "contact_phone", "VARCHAR(50)"),
    @("", "contact_email", "VARCHAR(255)"),
    @("", "is_active", "BOOLEAN")
)

$locationsFields = @(
    @("PK", "id", "BIGINT"),
    @("UK", "un_locode", "VARCHAR(10)"),
    @("", "name", "VARCHAR(255)"),
    @("", "city", "VARCHAR(100)"),
    @("", "country", "VARCHAR(100)"),
    @("", "latitude", "DECIMAL(10,7)"),
    @("", "longitude", "DECIMAL(10,7)"),
    @("", "type", "ENUM('SEA_PORT',...)")
)

$shipmentsFields = @(
    @("PK", "id", "BIGINT"),
    @("UK", "shipment_number", "VARCHAR(50)"),
    @("FK", "customer_id", "BIGINT"),
    @("FK", "carrier_id", "BIGINT"),
    @("FK", "origin_id", "BIGINT"),
    @("FK", "destination_id", "BIGINT"),
    @("", "cargo_type", "VARCHAR(100)"),
    @("", "total_weight_kg", "DECIMAL(12,2)"),
    @("", "total_volume_cbm", "DECIMAL(10,3)"),
    @("", "expected_departure", "DATETIME"),
    @("", "expected_arrival", "DATETIME"),
    @("", "estimated_arrival", "DATETIME"),
    @("", "current_status", "ENUM"),
    @("", "is_delayed", "BOOLEAN"),
    @("", "delay_hours", "DECIMAL(8,2)"),
    @("", "delay_severity", "ENUM"),
    @("", "deleted_at", "TIMESTAMP")
)

$itemsFields = @(
    @("PK", "id", "BIGINT"),
    @("FK", "shipment_id", "BIGINT"),
    @("", "item_description", "VARCHAR(255)"),
    @("", "quantity", "INT"),
    @("", "weight_kg", "DECIMAL(10,2)"),
    @("", "hs_code", "VARCHAR(20)")
)

$eventsFields = @(
    @("PK", "id", "BIGINT"),
    @("FK", "shipment_id", "BIGINT"),
    @("FK", "location_id", "BIGINT"),
    @("", "event_type", "VARCHAR(100)"),
    @("", "event_time", "DATETIME (UTC)"),
    @("", "latitude", "DECIMAL(10,7)"),
    @("", "longitude", "DECIMAL(10,7)"),
    @("", "notes", "TEXT"),
    @("", "is_exception", "BOOLEAN")
)

$exceptionsFields = @(
    @("PK", "id", "BIGINT"),
    @("FK", "shipment_id", "BIGINT"),
    @("FK", "tracking_event_id", "BIGINT"),
    @("", "exception_type", "VARCHAR(100)"),
    @("", "severity", "ENUM('LOW',...)"),
    @("", "status", "ENUM('OPEN',...)"),
    @("", "delay_hours", "DECIMAL(8,2)"),
    @("", "description", "TEXT")
)

# Draw Cards
$cUsers      = Draw-TableCard $g 50   120 280 $usersFields      "#0F172A" # Navy
$cAudit      = Draw-TableCard $g 50   460 280 $auditFields      "#475569" # Slate
$cShipments  = Draw-TableCard $g 400  120 380 $shipmentsFields  "#0284C7" # Ocean Sky Blue
$cCarriers   = Draw-TableCard $g 850  120 310 $carriersFields   "#0F172A" # Navy
$cExceptions = Draw-TableCard $g 850  370 310 $exceptionsFields "#DC2626" # Red
$cLocations  = Draw-TableCard $g 1230 120 320 $locationsFields  "#059669" # Emerald
$cItems      = Draw-TableCard $g 400  680 340 $itemsFields      "#475569" # Slate
$cEvents     = Draw-TableCard $g 850  680 340 $eventsFields     "#0D9488" # Teal

# Draw Connectors
# 1. Users -> Shipments (1:N)
Draw-Connector $g ($cUsers.X + $cUsers.Width) ($cUsers.Y + 50) ($cShipments.X) ($cShipments.Y + 50) "1:N" "#0284C7"

# 2. Users -> Audit Logs (1:N)
Draw-Connector $g ($cUsers.X + 80) ($cUsers.Y + $cUsers.Height) ($cAudit.X + 80) ($cAudit.Y) "1:N" "#475569"

# 3. Carriers -> Shipments (1:N)
Draw-Connector $g ($cCarriers.X) ($cCarriers.Y + 50) ($cShipments.X + $cShipments.Width) ($cShipments.Y + 80) "1:N" "#0F172A"

# 4. Locations -> Shipments (Origin) (1:N)
Draw-Connector $g ($cLocations.X) ($cLocations.Y + 50) ($cShipments.X + $cShipments.Width) ($cShipments.Y + 110) "1:N" "#059669"

# 5. Shipments -> Items (1:N)
Draw-Connector $g ($cShipments.X + 120) ($cShipments.Y + $cShipments.Height) ($cItems.X + 120) ($cItems.Y) "1:N" "#0284C7"

# 6. Shipments -> Events (1:N)
Draw-Connector $g ($cShipments.X + $cShipments.Width) ($cShipments.Y + 450) ($cEvents.X) ($cEvents.Y + 50) "1:N" "#0D9488"

# 7. Shipments -> Exceptions (1:N)
Draw-Connector $g ($cShipments.X + $cShipments.Width) ($cShipments.Y + 380) ($cExceptions.X) ($cExceptions.Y + 50) "1:N" "#DC2626"

# 8. Locations -> Events (1:N)
Draw-Connector $g ($cLocations.X + 100) ($cLocations.Y + $cLocations.Height) ($cEvents.X + 280) ($cEvents.Y) "1:N" "#059669"

# Save Output
$outPng = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\erd_diagram.png"
$bmp.Save($outPng, [System.Drawing.Imaging.ImageFormat]::Png)

$g.Dispose()
$bmp.Dispose()

Write-Host "ERD Diagram successfully generated at $outPng"
