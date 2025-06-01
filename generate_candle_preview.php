<?php
include 'koneksi.php';

function wrapTextGD($text, $font, $max_width) {
    $words = explode(' ', $text);
    $lines = [];
    $current_line = '';

    foreach ($words as $word) {
        $test_line = trim($current_line . ' ' . $word);
        $width = imagefontwidth($font) * strlen($test_line);

        if ($width > $max_width && $current_line !== '') {
            $lines[] = $current_line;
            $current_line = $word;
        } else {
            $current_line = $test_line;
        }
    }

    if (!empty($current_line)) {
        $lines[] = $current_line;
    }

    return $lines;
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$cart_item_id = $_POST['cart_item_id'] ?? '';
$custom_text = $_POST['custom_text'] ?? '';

if (empty($cart_item_id)) {
    echo json_encode(['success' => false, 'message' => 'Cart item ID is required']);
    exit;
}

try {
    $custom_dir = 'images/custom-candles/';
    if (!file_exists($custom_dir)) {
        mkdir($custom_dir, 0777, true);
    }

    $base_image_path = 'images/preview-candle.png';
    if (!file_exists($base_image_path)) {
        throw new Exception('Base candle image not found');
    }

    $base_image = imagecreatefrompng($base_image_path);
    if (!$base_image) {
        throw new Exception('Failed to load base image');
    }

    $image_width = imagesx($base_image);
    $image_height = imagesy($base_image);

    // Handle custom image upload if provided
    if (isset($_FILES['custom_image']) && $_FILES['custom_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded_image = $_FILES['custom_image'];
        
        // Validate image type
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = mime_content_type($uploaded_image['tmp_name']);
        
        if (!in_array($file_type, $allowed_types)) {
            throw new Exception('Invalid image type. Only JPEG, PNG, and GIF are allowed.');
        }

        // Create image resource based on type
        switch ($file_type) {
            case 'image/jpeg':
                $custom_image = imagecreatefromjpeg($uploaded_image['tmp_name']);
                break;
            case 'image/png':
                $custom_image = imagecreatefrompng($uploaded_image['tmp_name']);
                break;
            case 'image/gif':
                $custom_image = imagecreatefromgif($uploaded_image['tmp_name']);
                break;
        }

        if ($custom_image) {
            // Calculate position for custom image (top area)
            $custom_width = imagesx($custom_image);
            $custom_height = imagesy($custom_image);
            
            // Resize custom image to fit in upper area (adjust these values as needed)
            $max_custom_width = $image_width * 0.6; // 60% of base width
            $max_custom_height = $image_height * 0.4; // 40% of base height
            
            $scale = min($max_custom_width / $custom_width, $max_custom_height / $custom_height);
            $new_width = (int)($custom_width * $scale);
            $new_height = (int)($custom_height * $scale);
            
            // Create resized image
            $resized_custom = imagecreatetruecolor($new_width, $new_height);
            imagealphablending($resized_custom, false);
            imagesavealpha($resized_custom, true);
            
            imagecopyresampled($resized_custom, $custom_image, 0, 0, 0, 0, $new_width, $new_height, $custom_width, $custom_height);
            
            // Position custom image (center-top area)
            $custom_x = (int)(($image_width - $new_width) / 2);
            $custom_y = (int)($image_height * 0.28); // 15% from top
            
            // Enable alpha blending on base image
            imagealphablending($base_image, true);
            imagesavealpha($base_image, true);

            // Copy resized image with transparency preserved
            imagecopy($base_image, $resized_custom, $custom_x, $custom_y, 0, 0, $new_width, $new_height);
            
            imagedestroy($custom_image);
            imagedestroy($resized_custom);
        }
    }

    if (!empty($custom_text)) {
        $text_color = imagecolorallocate($base_image, 0, 0, 0);
        $font_path = 'fonts/montserrat.ttf';
        $text_size = 28;

        if (file_exists($font_path)) {
            // Gunakan font TTF
            $max_width = $image_width * 0.7;
            $words = explode(' ', $custom_text);
            $lines = [];
            $current_line = '';

            foreach ($words as $word) {
                $test_line = trim($current_line . ' ' . $word);
                $box = imagettfbbox($text_size, 0, $font_path, $test_line);
                $line_width = $box[2] - $box[0];

                if ($line_width > $max_width && $current_line !== '') {
                    $lines[] = $current_line;
                    $current_line = $word;
                } else {
                    $current_line = $test_line;
                }
            }

            if (!empty($current_line)) {
                $lines[] = $current_line;
            }

            $line_height = $text_size + 5;
            $total_text_height = count($lines) * $line_height;

            // Atur posisi teks di bawah
            $y_start = $image_height - $total_text_height - 190; // 30px margin dari bawah

            foreach ($lines as $i => $line) {
                $box = imagettfbbox($text_size, 0, $font_path, $line);
                $line_width = $box[2] - $box[0];
                $x = ($image_width - $line_width) / 2;
                $y = $y_start + ($i * $line_height);
                imagettftext($base_image, $text_size, 0, $x, $y, $text_color, $font_path, $line);
            }

        } else {
            // Fallback ke built-in font
            $font = 4;
            $font_height = imagefontheight($font);
            $max_width = $image_width * 0.7;

            $lines = wrapTextGD($custom_text, $font, $max_width);
            $y_start = (int)($image_height * 0.80);

            foreach ($lines as $i => $line) {
                $x = ($image_width - imagefontwidth($font) * strlen($line)) / 2;
                $y = $y_start + ($i * $font_height);
                imagestring($base_image, $font, $x, $y, $line, $text_color);
            }
        }
    }

    // Generate and save
    $preview_filename = 'candle_preview_' . $cart_item_id . '_' . time() . '.png';
    $preview_path = $custom_dir . $preview_filename;

    // Remove old preview
    $stmt = $conn->prepare("SELECT preview_image FROM cart_items WHERE cart_item_id = ?");
    $stmt->bind_param("i", $cart_item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $old_preview = $row['preview_image'];
        if (!empty($old_preview) && file_exists($custom_dir . $old_preview)) {
            unlink($custom_dir . $old_preview);
        }
    }

    // Save preview image
    if (imagepng($base_image, $preview_path)) {
        $update_stmt = $conn->prepare("UPDATE cart_items SET preview_image = ?, custom_text = ? WHERE cart_item_id = ?");
        $update_stmt->bind_param("ssi", $preview_filename, $custom_text, $cart_item_id);
        $update_stmt->execute();

        if (isset($_FILES['custom_image']) && $_FILES['custom_image']['error'] === UPLOAD_ERR_OK) {
            $custom_image_name = 'custom_' . $cart_item_id . '_' . time() . '.' . pathinfo($_FILES['custom_image']['name'], PATHINFO_EXTENSION);
            $custom_image_path = 'uploads/custom/' . $custom_image_name;
            if (!file_exists('uploads/custom/')) {
                mkdir('uploads/custom/', 0777, true);
            }
            if (move_uploaded_file($_FILES['custom_image']['tmp_name'], $custom_image_path)) {
                $update_custom_stmt = $conn->prepare("UPDATE cart_items SET custom_image = ? WHERE cart_item_id = ?");
                $update_custom_stmt->bind_param("si", $custom_image_name, $cart_item_id);
                $update_custom_stmt->execute();
            }
        }

        echo json_encode([
            'success' => true,
            'message' => 'Preview generated successfully',
            'preview_image' => $preview_filename,
            'preview_path' => $preview_path
        ]);
    } else {
        throw new Exception('Failed to save preview image');
    }

    imagedestroy($base_image);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
