Add-Type -AssemblyName System.Drawing

$width = 1650
$height = 1180
$bmp = New-Object System.Drawing.Bitmap $width, $height
$g = [System.Drawing.Graphics]::FromImage($bmp)

$g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit
$g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic

# Background: Crisp clean white
$bgBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
$g.FillRectangle($bgBrush, 0, 0, $width, $height)

# Elegant double border
$borderPen1 = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(15, 23, 42), 3) # dark navy/black
$g.DrawRectangle($borderPen1, 20, 20, $width - 40, $height - 40)
$borderPen2 = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(226, 232, 240), 1)
$g.DrawRectangle($borderPen2, 26, 26, $width - 52, $height - 52)

# Fonts
$fontTitle = New-Object System.Drawing.Font("Arial", 22, [System.Drawing.FontStyle]::Bold)
$fontSub = New-Object System.Drawing.Font("Arial", 11.5, [System.Drawing.FontStyle]::Regular)
$fontCardHeader = New-Object System.Drawing.Font("Arial", 12, [System.Drawing.FontStyle]::Bold)
$fontBadge = New-Object System.Drawing.Font("Arial", 8.5, [System.Drawing.FontStyle]::Bold)
$fontField = New-Object System.Drawing.Font("Arial", 9.5, [System.Drawing.FontStyle]::Regular)
$fontType = New-Object System.Drawing.Font("Consolas", 8.5, [System.Drawing.FontStyle]::Regular)
$fontRel = New-Object System.Drawing.Font("Arial", 9.5, [System.Drawing.FontStyle]::Bold)

# Title Banner
$brushBlack = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(15, 23, 42))
$brushSlate = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(71, 85, 105))
$g.DrawString("CARGOTRACE - ENTITY RELATIONSHIP DIAGRAM (ERD)", $fontTitle, $brushBlack, 50, 42)
$g.DrawString("Model Relasional Basis Data Logistik Global (Third Normal Form - 3NF)", $fontSub, $brushSlate, 52, 78)

# Function to draw an Entity Card
function Draw-TableCard {
    param(
        $g,
        [int]$x,
        [int]$y,
        [int]$w,
        [string]$tableName,
        $fields,
        [string]$headerColorHex
    )
    
    $lineHeight = 24
    $headerHeight = 34
    $cardHeight = $headerHeight + ($fields.Count * $lineHeight) + 12
    
    # Shadow
    $shadowBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(25, 0, 0, 0))
    $g.FillRectangle($shadowBrush, $x + 4, $y + 4, $w, $cardHeight)
    
    # White Card Body
    $cardBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $g.FillRectangle($cardBg, $x, $y, $w, $cardHeight)
    
    # Header Banner
    $hdrColor = [System.Drawing.ColorTranslator]::FromHtml($headerColorHex)
    $hdrBrush = New-Object System.Drawing.SolidBrush ($hdrColor)
    $g.FillRectangle($hdrBrush, $x, $y, $w, $headerHeight)
    
    # Header Text
    $whiteBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $g.DrawString($tableName, $fontCardHeader, $whiteBrush, $x + 12, $y + 7)
    
    # Card Outer Border
    $cPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(148, 163, 184), 1.5)
    $g.DrawRectangle($cPen, $x, $y, $w, $cardHeight)
    
    # Fields
    $curY = $y + $headerHeight + 6
    $fBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(15, 23, 42)) # black text
    $tBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(100, 116, 139)) # slate text
    
    # Badge Brushes
    $pkBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(254, 243, 199)) # amber-100
    $pkText = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(180, 83, 9)) # amber-700
    $fkBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(224, 242, 254)) # sky-100
    $fkText = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(2, 132, 199)) # sky-600
    $ukBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(243, 232, 255)) # purple-100
    $ukText = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(124, 58, 237)) # purple-600

    foreach ($f in $fields) {
        $keyTag = $f.Key
        $fName  = $f.Name
        $fType  = $f.Type
        
        # Draw Key Badge
        if ($keyTag -eq "PK") {
            $g.FillRectangle($pkBg, $x + 10, $curY + 2, 22, 16)
            $g.DrawString("PK", $fontBadge, $pkText, $x + 13, $curY + 3)
        } elseif ($keyTag -eq "FK") {
            $g.FillRectangle($fkBg, $x + 10, $curY + 2, 22, 16)
            $g.DrawString("FK", $fontBadge, $fkText, $x + 13, $curY + 3)
        } elseif ($keyTag -eq "UK") {
            $g.FillRectangle($ukBg, $x + 10, $curY + 2, 22, 16)
            $g.DrawString("UK", $fontBadge, $ukText, $x + 13, $curY + 3)
        }
        
        # Field Name
        $g.DrawString($fName, $fontField, $fBrush, $x + 38, $curY + 2)
        
        # Data Type (Right aligned)
        $typeSize = $g.MeasureString($fType, $fontType)
        $g.DrawString($fType, $fontType, $tBrush, ($x + $w - $typeSize.Width - 12), $curY + 3)
        
        # Subtle horizontal divider
        $divPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(241, 245, 249), 1)
        $g.DrawLine($divPen, $x + 8, $curY + $lineHeight - 2, $x + $w - 8, $curY + $lineHeight - 2)
        
        $curY += $lineHeight
    }
    
    return [PSCustomObject]@{ X = $x; Y = $y; Width = $w; Height = $cardHeight }
}

# Connector drawing helper
function Draw-Connector {
    param(
        $g,
        [int]$p1x,
        [int]$p1y,
        [int]$p2x,
        [int]$p2y,
        [string]$label,
        [string]$colorHex
    )
    
    $c = [System.Drawing.ColorTranslator]::FromHtml($colorHex)
    $pen = New-Object System.Drawing.Pen ($c, 2.5)
    $brush = New-Object System.Drawing.SolidBrush ($c)
    
    # Path
    if ($p1x -eq $p2x -or $p1y -eq $p2y) {
        $g.DrawLine($pen, $p1x, $p1y, $p2x, $p2y)
    } else {
        $midX = [int](($p1x + $p2x) / 2)
        $g.DrawLine($pen, $p1x, $p1y, $midX, $p1y)
        $g.DrawLine($pen, $midX, $p1y, $midX, $p2y)
        $g.DrawLine($pen, $midX, $p2y, $p2x, $p2y)
    }
    
    # Circle anchor at start (1 side)
    $g.FillEllipse($brush, $p1x - 4, $p1y - 4, 8, 8)
    # Circle anchor at end (N side)
    $g.FillEllipse($brush, $p2x - 5, $p2y - 5, 10, 10)
    
    # Label Box
    if ($label) {
        $lblX = [int](($p1x + $p2x) / 2) - 16
        $lblY = [int](($p1y + $p2y) / 2) - 10
        $bgLbl = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
        $lblPen = New-Object System.Drawing.Pen ($c, 1)
        $g.FillRectangle($bgLbl, $lblX, $lblY, 32, 18)
        $g.DrawRectangle($lblPen, $lblX, $lblY, 32, 18)
        $g.DrawString($label, $fontRel, $brush, $lblX + 4, $lblY + 2)
    }
}

# 1. USERS
$usersFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="email"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="password"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="role"; Type="ENUM('admin',...)" },
    [PSCustomObject]@{ Key="";   Name="company_name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="created_at"; Type="TIMESTAMP" }
)

# 2. AUDIT LOGS
$auditFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="user_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="action"; Type="VARCHAR(50)" },
    [PSCustomObject]@{ Key="";   Name="auditable_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="auditable_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="old_values"; Type="JSON" },
    [PSCustomObject]@{ Key="";   Name="new_values"; Type="JSON" },
    [PSCustomObject]@{ Key="";   Name="ip_address"; Type="VARCHAR(45)" },
    [PSCustomObject]@{ Key="";   Name="created_at"; Type="TIMESTAMP" }
)

# 3. CARRIERS
$carriersFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="scac_code"; Type="VARCHAR(10)" },
    [PSCustomObject]@{ Key="";   Name="name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="contact_phone"; Type="VARCHAR(50)" },
    [PSCustomObject]@{ Key="";   Name="contact_email"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="is_active"; Type="BOOLEAN" }
)

# 4. LOCATIONS
$locationsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="un_locode"; Type="VARCHAR(10)" },
    [PSCustomObject]@{ Key="";   Name="name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="city"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="country"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="latitude"; Type="DECIMAL(10,7)" },
    [PSCustomObject]@{ Key="";   Name="longitude"; Type="DECIMAL(10,7)" },
    [PSCustomObject]@{ Key="";   Name="type"; Type="ENUM('SEA_PORT',...)" }
)

# 5. SHIPMENTS
$shipmentsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="shipment_number"; Type="VARCHAR(50)" },
    [PSCustomObject]@{ Key="FK"; Name="customer_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="carrier_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="origin_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="destination_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="cargo_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="total_weight_kg"; Type="DECIMAL(12,2)" },
    [PSCustomObject]@{ Key="";   Name="total_volume_cbm"; Type="DECIMAL(10,3)" },
    [PSCustomObject]@{ Key="";   Name="expected_departure"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="expected_arrival"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="estimated_arrival"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="current_status"; Type="ENUM" },
    [PSCustomObject]@{ Key="";   Name="is_delayed"; Type="BOOLEAN" },
    [PSCustomObject]@{ Key="";   Name="delay_hours"; Type="DECIMAL(8,2)" },
    [PSCustomObject]@{ Key="";   Name="delay_severity"; Type="ENUM" },
    [PSCustomObject]@{ Key="";   Name="deleted_at"; Type="TIMESTAMP" }
)

# 6. SHIPMENT ITEMS
$itemsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="item_description"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="quantity"; Type="INT" },
    [PSCustomObject]@{ Key="";   Name="weight_kg"; Type="DECIMAL(10,2)" },
    [PSCustomObject]@{ Key="";   Name="hs_code"; Type="VARCHAR(20)" }
)

# 7. TRACKING EVENTS
$eventsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="location_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="event_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="event_time"; Type="DATETIME (UTC)" },
    [PSCustomObject]@{ Key="";   Name="latitude"; Type="DECIMAL(10,7)" },
    [PSCustomObject]@{ Key="";   Name="longitude"; Type="DECIMAL(10,7)" },
    [PSCustomObject]@{ Key="";   Name="notes"; Type="TEXT" },
    [PSCustomObject]@{ Key="";   Name="is_exception"; Type="BOOLEAN" }
)

# 8. SHIPMENT EXCEPTIONS
$exceptionsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="tracking_event_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="exception_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="severity"; Type="ENUM('LOW',...)" },
    [PSCustomObject]@{ Key="";   Name="status"; Type="ENUM('OPEN',...)" },
    [PSCustomObject]@{ Key="";   Name="delay_hours"; Type="DECIMAL(8,2)" },
    [PSCustomObject]@{ Key="";   Name="description"; Type="TEXT" }
)

# Draw All Cards with explicit Named Parameters
$cUsers      = Draw-TableCard -g $g -x 50   -y 125 -w 290 -tableName "USERS"               -fields $usersFields      -headerColorHex "#0F172A"
$cAudit      = Draw-TableCard -g $g -x 50   -y 420 -w 290 -tableName "AUDIT_LOGS"          -fields $auditFields      -headerColorHex "#334155"
$cShipments  = Draw-TableCard -g $g -x 420  -y 125 -w 390 -tableName "SHIPMENTS"           -fields $shipmentsFields  -headerColorHex "#0284C7"
$cCarriers   = Draw-TableCard -g $g -x 880  -y 125 -w 320 -tableName "CARRIERS"            -fields $carriersFields   -headerColorHex "#0F172A"
$cExceptions = Draw-TableCard -g $g -x 880  -y 390 -w 320 -tableName "SHIPMENT_EXCEPTIONS" -fields $exceptionsFields -headerColorHex "#DC2626"
$cLocations  = Draw-TableCard -g $g -x 1270 -y 125 -w 330 -tableName "LOCATIONS"           -fields $locationsFields  -headerColorHex "#059669"
$cItems      = Draw-TableCard -g $g -x 420  -y 720 -w 350 -tableName "SHIPMENT_ITEMS"      -fields $itemsFields      -headerColorHex "#475569"
$cEvents     = Draw-TableCard -g $g -x 880  -y 720 -w 350 -tableName "TRACKING_EVENTS"     -fields $eventsFields     -headerColorHex "#0D9488"

# Connectors
# 1. Users -> Shipments (1:N)
Draw-Connector -g $g -p1x ($cUsers.X + $cUsers.Width) -p1y ($cUsers.Y + 60) -p2x ($cShipments.X) -p2y ($cShipments.Y + 60) -label "1:N" -colorHex "#0284C7"

# 2. Users -> Audit Logs (1:N)
Draw-Connector -g $g -p1x ($cUsers.X + 80) -p1y ($cUsers.Y + $cUsers.Height) -p2x ($cAudit.X + 80) -p2y ($cAudit.Y) -label "1:N" -colorHex "#334155"

# 3. Carriers -> Shipments (1:N)
Draw-Connector -g $g -p1x ($cCarriers.X) -p1y ($cCarriers.Y + 60) -p2x ($cShipments.X + $cShipments.Width) -p2y ($cShipments.Y + 90) -label "1:N" -colorHex "#0F172A"

# 4. Locations -> Shipments (1:N)
Draw-Connector -g $g -p1x ($cLocations.X) -p1y ($cLocations.Y + 60) -p2x ($cShipments.X + $cShipments.Width) -p2y ($cShipments.Y + 120) -label "1:N" -colorHex "#059669"

# 5. Shipments -> Items (1:N)
Draw-Connector -g $g -p1x ($cShipments.X + 120) -p1y ($cShipments.Y + $cShipments.Height) -p2x ($cItems.X + 120) -p2y ($cItems.Y) -label "1:N" -colorHex "#0284C7"

# 6. Shipments -> Exceptions (1:N)
Draw-Connector -g $g -p1x ($cShipments.X + $cShipments.Width) -p1y ($cShipments.Y + 390) -p2x ($cExceptions.X) -p2y ($cExceptions.Y + 60) -label "1:N" -colorHex "#DC2626"

# 7. Shipments -> Events (1:N)
Draw-Connector -g $g -p1x ($cShipments.X + $cShipments.Width) -p1y ($cShipments.Y + 480) -p2x ($cEvents.X) -p2y ($cEvents.Y + 60) -label "1:N" -colorHex "#0D9488"

# 8. Locations -> Events (1:N)
Draw-Connector -g $g -p1x ($cLocations.X + 100) -p1y ($cLocations.Y + $cLocations.Height) -p2x ($cEvents.X + 300) -p2y ($cEvents.Y) -label "1:N" -colorHex "#059669"

# Save
$outPng = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\erd_diagram.png"
$bmp.Save($outPng, [System.Drawing.Imaging.ImageFormat]::Png)

$g.Dispose()
$bmp.Dispose()

Write-Host "ERD Diagram successfully generated with full text at $outPng"
