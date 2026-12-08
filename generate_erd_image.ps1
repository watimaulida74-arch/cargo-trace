Add-Type -AssemblyName System.Drawing

$width = 1650
$height = 1220
$bmp = New-Object System.Drawing.Bitmap $width, $height
$g = [System.Drawing.Graphics]::FromImage($bmp)

$g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit
$g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic

# Background: Crisp clean white
$bgBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
$g.FillRectangle($bgBrush, 0, 0, $width, $height)

# Double border
$borderPen1 = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(15, 23, 42), 3)
$g.DrawRectangle($borderPen1, 20, 20, $width - 40, $height - 40)
$borderPen2 = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(226, 232, 240), 1)
$g.DrawRectangle($borderPen2, 26, 26, $width - 52, $height - 52)

# Fonts
$fontTitle = New-Object System.Drawing.Font("Arial", 22, [System.Drawing.FontStyle]::Bold)
$fontSub = New-Object System.Drawing.Font("Arial", 11.5, [System.Drawing.FontStyle]::Regular)
$fontCardHeader = New-Object System.Drawing.Font("Arial", 11.5, [System.Drawing.FontStyle]::Bold)
$fontBadge = New-Object System.Drawing.Font("Arial", 8.5, [System.Drawing.FontStyle]::Bold)
$fontField = New-Object System.Drawing.Font("Arial", 9.5, [System.Drawing.FontStyle]::Regular)
$fontType = New-Object System.Drawing.Font("Consolas", 8.5, [System.Drawing.FontStyle]::Regular)
$fontRel = New-Object System.Drawing.Font("Arial", 9.5, [System.Drawing.FontStyle]::Bold)

# Title Banner
$brushBlack = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(15, 23, 42))
$brushSlate = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(71, 85, 105))
$g.DrawString("CARGOTRACE - ENTITY RELATIONSHIP DIAGRAM (ERD)", $fontTitle, $brushBlack, 50, 42)
$g.DrawString("Model Relasional Basis Data Logistik Global (9 Entitas Utama & Kardinalitas 3NF)", $fontSub, $brushSlate, 52, 78)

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
    
    $lineHeight = 23
    $headerHeight = 32
    $cardHeight = $headerHeight + ($fields.Count * $lineHeight) + 10
    
    $shadowBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(25, 0, 0, 0))
    $g.FillRectangle($shadowBrush, $x + 4, $y + 4, $w, $cardHeight)
    
    $cardBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $g.FillRectangle($cardBg, $x, $y, $w, $cardHeight)
    
    $hdrColor = [System.Drawing.ColorTranslator]::FromHtml($headerColorHex)
    $hdrBrush = New-Object System.Drawing.SolidBrush ($hdrColor)
    $g.FillRectangle($hdrBrush, $x, $y, $w, $headerHeight)
    
    $whiteBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $g.DrawString($tableName, $fontCardHeader, $whiteBrush, $x + 12, $y + 6)
    
    $cPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(148, 163, 184), 1.5)
    $g.DrawRectangle($cPen, $x, $y, $w, $cardHeight)
    
    $curY = $y + $headerHeight + 5
    $fBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(15, 23, 42))
    $tBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(100, 116, 139))
    
    $pkBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(254, 243, 199))
    $pkText = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(180, 83, 9))
    $fkBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(224, 242, 254))
    $fkText = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(2, 132, 199))
    $ukBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(243, 232, 255))
    $ukText = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(124, 58, 237))

    foreach ($f in $fields) {
        $keyTag = $f.Key
        $fName  = $f.Name
        $fType  = $f.Type
        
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
        
        $g.DrawString($fName, $fontField, $fBrush, $x + 38, $curY + 2)
        
        $typeSize = $g.MeasureString($fType, $fontType)
        $g.DrawString($fType, $fontType, $tBrush, ($x + $w - $typeSize.Width - 12), $curY + 3)
        
        $divPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(241, 245, 249), 1)
        $g.DrawLine($divPen, $x + 8, $curY + $lineHeight - 2, $x + $w - 8, $curY + $lineHeight - 2)
        
        $curY += $lineHeight
    }
    
    return [PSCustomObject]@{ X = $x; Y = $y; Width = $w; Height = $cardHeight }
}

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
    
    if ($p1x -eq $p2x -or $p1y -eq $p2y) {
        $g.DrawLine($pen, $p1x, $p1y, $p2x, $p2y)
    } else {
        $midX = [int](($p1x + $p2x) / 2)
        $g.DrawLine($pen, $p1x, $p1y, $midX, $p1y)
        $g.DrawLine($pen, $midX, $p1y, $midX, $p2y)
        $g.DrawLine($pen, $midX, $p2y, $p2x, $p2y)
    }
    
    $g.FillEllipse($brush, $p1x - 4, $p1y - 4, 8, 8)
    $g.FillEllipse($brush, $p2x - 5, $p2y - 5, 10, 10)
    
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

$usersFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="email"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="password"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="role"; Type="ENUM('admin',...)" },
    [PSCustomObject]@{ Key="";   Name="company_name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="phone"; Type="VARCHAR(50)" }
)

$auditFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="user_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="action"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="entity_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="entity_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="old_values"; Type="JSON" },
    [PSCustomObject]@{ Key="";   Name="new_values"; Type="JSON" },
    [PSCustomObject]@{ Key="";   Name="ip_address"; Type="VARCHAR(45)" }
)

$notifFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="user_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="type"; Type="VARCHAR(50)" },
    [PSCustomObject]@{ Key="";   Name="title"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="message"; Type="TEXT" },
    [PSCustomObject]@{ Key="";   Name="is_read"; Type="BOOLEAN" }
)

$carriersFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="code"; Type="VARCHAR(20)" },
    [PSCustomObject]@{ Key="";   Name="name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="service_type"; Type="ENUM" },
    [PSCustomObject]@{ Key="";   Name="contact_email"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="status"; Type="ENUM('ACTIVE',...)" }
)

$locationsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="code"; Type="VARCHAR(20)" },
    [PSCustomObject]@{ Key="";   Name="name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="type"; Type="ENUM('PORT',...)" },
    [PSCustomObject]@{ Key="";   Name="city"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="country"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="latitude"; Type="DECIMAL(10,6)" },
    [PSCustomObject]@{ Key="";   Name="longitude"; Type="DECIMAL(10,6)" },
    [PSCustomObject]@{ Key="";   Name="timezone"; Type="VARCHAR(50)" }
)

$shipmentsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="UK"; Name="shipment_number"; Type="VARCHAR(50)" },
    [PSCustomObject]@{ Key="FK"; Name="customer_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="carrier_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="origin_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="destination_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="current_location_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="cargo_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="total_weight_kg"; Type="DECIMAL(12,2)" },
    [PSCustomObject]@{ Key="";   Name="total_volume_cbm"; Type="DECIMAL(10,2)" },
    [PSCustomObject]@{ Key="";   Name="expected_departure"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="expected_arrival"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="estimated_arrival"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="current_status"; Type="ENUM" },
    [PSCustomObject]@{ Key="";   Name="is_delayed"; Type="BOOLEAN" },
    [PSCustomObject]@{ Key="";   Name="delay_hours"; Type="DECIMAL(8,2)" },
    [PSCustomObject]@{ Key="";   Name="delay_severity"; Type="ENUM" },
    [PSCustomObject]@{ Key="";   Name="deleted_at"; Type="TIMESTAMP" }
)

$itemsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="item_name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="quantity"; Type="INT" },
    [PSCustomObject]@{ Key="";   Name="weight_kg"; Type="DECIMAL(10,2)" },
    [PSCustomObject]@{ Key="";   Name="hs_code"; Type="VARCHAR(30)" }
)

$eventsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="location_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="created_by"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="status"; Type="VARCHAR(50)" },
    [PSCustomObject]@{ Key="";   Name="event_type"; Type="VARCHAR(100)" },
    [PSCustomObject]@{ Key="";   Name="location_name"; Type="VARCHAR(255)" },
    [PSCustomObject]@{ Key="";   Name="latitude"; Type="DECIMAL(10,6)" },
    [PSCustomObject]@{ Key="";   Name="longitude"; Type="DECIMAL(10,6)" },
    [PSCustomObject]@{ Key="";   Name="is_exception"; Type="BOOLEAN" },
    [PSCustomObject]@{ Key="";   Name="event_time"; Type="DATETIME" }
)

$exceptionsFields = @(
    [PSCustomObject]@{ Key="PK"; Name="id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="shipment_id"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="reported_by"; Type="BIGINT" },
    [PSCustomObject]@{ Key="FK"; Name="resolved_by"; Type="BIGINT" },
    [PSCustomObject]@{ Key="";   Name="exception_type"; Type="ENUM" },
    [PSCustomObject]@{ Key="";   Name="severity"; Type="ENUM('LOW',...)" },
    [PSCustomObject]@{ Key="";   Name="status"; Type="ENUM('OPEN',...)" },
    [PSCustomObject]@{ Key="";   Name="detected_at"; Type="DATETIME" },
    [PSCustomObject]@{ Key="";   Name="resolved_at"; Type="DATETIME" }
)

# Draw All 9 Cards
$cUsers      = Draw-TableCard -g $g -x 50   -y 125 -w 290 -tableName "USERS"               -fields $usersFields      -headerColorHex "#0F172A"
$cAudit      = Draw-TableCard -g $g -x 50   -y 390 -w 290 -tableName "AUDIT_LOGS"          -fields $auditFields      -headerColorHex "#334155"
$cNotif      = Draw-TableCard -g $g -x 50   -y 690 -w 290 -tableName "NOTIFICATIONS"       -fields $notifFields      -headerColorHex "#475569"
$cShipments  = Draw-TableCard -g $g -x 420  -y 125 -w 395 -tableName "SHIPMENTS"           -fields $shipmentsFields  -headerColorHex "#0284C7"
$cItems      = Draw-TableCard -g $g -x 420  -y 700 -w 350 -tableName "SHIPMENT_ITEMS"      -fields $itemsFields      -headerColorHex "#475569"
$cCarriers   = Draw-TableCard -g $g -x 890  -y 125 -w 320 -tableName "CARRIERS"            -fields $carriersFields   -headerColorHex "#0F172A"
$cExceptions = Draw-TableCard -g $g -x 890  -y 370 -w 320 -tableName "SHIPMENT_EXCEPTIONS" -fields $exceptionsFields -headerColorHex "#DC2626"
$cEvents     = Draw-TableCard -g $g -x 890  -y 700 -w 340 -tableName "TRACKING_EVENTS"     -fields $eventsFields     -headerColorHex "#0D9488"
$cLocations  = Draw-TableCard -g $g -x 1280 -y 125 -w 320 -tableName "LOCATIONS"           -fields $locationsFields  -headerColorHex "#059669"

# Connectors (Clean non-overlapping orthogonal routing)
# 1. Users -> Shipments (1:N)
Draw-Connector -g $g -p1x ($cUsers.X + $cUsers.Width) -p1y ($cUsers.Y + 60) -p2x ($cShipments.X) -p2y ($cShipments.Y + 60) -label "1:N" -colorHex "#0284C7"

# 2. Users -> Audit Logs (1:N)
Draw-Connector -g $g -p1x ($cUsers.X + 80) -p1y ($cUsers.Y + $cUsers.Height) -p2x ($cAudit.X + 80) -p2y ($cAudit.Y) -label "1:N" -colorHex "#334155"

# 3. Shipments -> Notifications (1:N)
Draw-Connector -g $g -p1x ($cShipments.X) -p1y ($cShipments.Y + 370) -p2x ($cNotif.X + $cNotif.Width) -p2y ($cNotif.Y + 60) -label "1:N" -colorHex "#475569"

# 4. Carriers -> Shipments (1:N)
Draw-Connector -g $g -p1x ($cCarriers.X) -p1y ($cCarriers.Y + 85) -p2x ($cShipments.X + $cShipments.Width) -p2y ($cShipments.Y + 115) -label "1:N" -colorHex "#0F172A"

# 5. Locations -> Shipments (1:N) routed neatly above Carriers at y=102
$locPen = New-Object System.Drawing.Pen ([System.Drawing.ColorTranslator]::FromHtml("#059669"), 2.5)
$locBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.ColorTranslator]::FromHtml("#059669"))
$lx1 = $cLocations.X + 120; $ly1 = $cLocations.Y
$lx2 = $cShipments.X + $cShipments.Width - 60; $ly2 = $cShipments.Y
$g.DrawLine($locPen, $lx1, $ly1, $lx1, 102)
$g.DrawLine($locPen, $lx1, 102, $lx2, 102)
$g.DrawLine($locPen, $lx2, 102, $lx2, $ly2)
$g.FillEllipse($locBrush, $lx1 - 4, $ly1 - 4, 8, 8)
$g.FillEllipse($locBrush, $lx2 - 5, $ly2 - 5, 10, 10)
$lblBgLoc = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
$lblPenLoc = New-Object System.Drawing.Pen ([System.Drawing.ColorTranslator]::FromHtml("#059669"), 1)
$g.FillRectangle($lblBgLoc, 1030, 93, 32, 18)
$g.DrawRectangle($lblPenLoc, 1030, 93, 32, 18)
$g.DrawString("1:N", $fontRel, $locBrush, 1034, 95)

# 6. Shipments -> Items (1:N)
Draw-Connector -g $g -p1x ($cShipments.X + 120) -p1y ($cShipments.Y + $cShipments.Height) -p2x ($cItems.X + 120) -p2y ($cItems.Y) -label "1:N" -colorHex "#0284C7"

# 7. Shipments -> Exceptions (1:N)
Draw-Connector -g $g -p1x ($cShipments.X + $cShipments.Width) -p1y ($cShipments.Y + 320) -p2x ($cExceptions.X) -p2y ($cExceptions.Y + 60) -label "1:N" -colorHex "#DC2626"

# 8. Shipments -> Events (1:N)
Draw-Connector -g $g -p1x ($cShipments.X + $cShipments.Width) -p1y ($cShipments.Y + 410) -p2x ($cEvents.X) -p2y ($cEvents.Y + 60) -label "1:N" -colorHex "#0D9488"

# 9. Locations -> Events (1:N)
Draw-Connector -g $g -p1x ($cLocations.X + 120) -p1y ($cLocations.Y + $cLocations.Height) -p2x ($cEvents.X + 290) -p2y ($cEvents.Y) -label "1:N" -colorHex "#059669"

$outPng = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\erd_diagram.png"
$bmp.Save($outPng, [System.Drawing.Imaging.ImageFormat]::Png)

$g.Dispose()
$bmp.Dispose()

Write-Host "Updated ERD Diagram (9 entities) successfully generated at $outPng"
