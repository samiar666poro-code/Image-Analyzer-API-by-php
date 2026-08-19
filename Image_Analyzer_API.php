<?php

class ImageAnalyzerAPI {
    
    private $uploadDir = 'generator';
    private $image;
    private $width;
    private $height;
    private $imagePath;
    private $requestMethod;
    private $colorPalette = [];
    private $imageFeatures = [];
    
    public function __construct() {
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
            chmod($this->uploadDir, 0777);
        }
        $this->requestMethod = $_SERVER['REQUEST_METHOD'];
        $this->initColorPalette();
    }
    
    private function initColorPalette() {
        $this->colorPalette = [
            'قرمز خالص' => ['r_min' => 220, 'r_max' => 255, 'g_min' => 0, 'g_max' => 50, 'b_min' => 0, 'b_max' => 50],
            'قرمز تیره' => ['r_min' => 150, 'r_max' => 219, 'g_min' => 0, 'g_max' => 50, 'b_min' => 0, 'b_max' => 50],
            'قرمز آجری' => ['r_min' => 170, 'r_max' => 210, 'g_min' => 60, 'g_max' => 100, 'b_min' => 40, 'b_max' => 80],
            'صورتی پررنگ' => ['r_min' => 220, 'r_max' => 255, 'g_min' => 100, 'g_max' => 170, 'b_min' => 160, 'b_max' => 220],
            'صورتی' => ['r_min' => 230, 'r_max' => 255, 'g_min' => 140, 'g_max' => 200, 'b_min' => 180, 'b_max' => 240],
            'صورتی روشن' => ['r_min' => 250, 'r_max' => 255, 'g_min' => 180, 'g_max' => 220, 'b_min' => 210, 'b_max' => 250],
            'صورتی ملایم' => ['r_min' => 240, 'r_max' => 255, 'g_min' => 170, 'g_max' => 210, 'b_min' => 190, 'b_max' => 230],
            'صورتی کمرنگ' => ['r_min' => 255, 'r_max' => 255, 'g_min' => 200, 'g_max' => 235, 'b_min' => 220, 'b_max' => 255],
            'صورتی تیره' => ['r_min' => 160, 'r_max' => 200, 'g_min' => 70, 'g_max' => 120, 'b_min' => 120, 'b_max' => 170],
            'رز گلد' => ['r_min' => 180, 'r_max' => 220, 'g_min' => 120, 'g_max' => 160, 'b_min' => 140, 'b_max' => 180],
            'نارنجی' => ['r_min' => 240, 'r_max' => 255, 'g_min' => 140, 'g_max' => 200, 'b_min' => 0, 'b_max' => 50],
            'نارنجی تیره' => ['r_min' => 200, 'r_max' => 239, 'g_min' => 100, 'g_max' => 150, 'b_min' => 0, 'b_max' => 40],
            'هلویی' => ['r_min' => 250, 'r_max' => 255, 'g_min' => 200, 'g_max' => 230, 'b_min' => 150, 'b_max' => 200],
            'هویجی' => ['r_min' => 230, 'r_max' => 255, 'g_min' => 120, 'g_max' => 180, 'b_min' => 0, 'b_max' => 50],
            'زرد' => ['r_min' => 240, 'r_max' => 255, 'g_min' => 220, 'g_max' => 255, 'b_min' => 0, 'b_max' => 100],
            'زرد طلایی' => ['r_min' => 220, 'r_max' => 255, 'g_min' => 180, 'g_max' => 220, 'b_min' => 0, 'b_max' => 80],
            'زرد کمرنگ' => ['r_min' => 255, 'r_max' => 255, 'g_min' => 240, 'g_max' => 255, 'b_min' => 150, 'b_max' => 220],
            'لیمویی' => ['r_min' => 200, 'r_max' => 240, 'g_min' => 220, 'g_max' => 255, 'b_min' => 80, 'b_max' => 160],
            'سبز' => ['r_min' => 0, 'r_max' => 80, 'g_min' => 180, 'g_max' => 255, 'b_min' => 0, 'b_max' => 100],
            'سبز روشن' => ['r_min' => 100, 'r_max' => 180, 'g_min' => 220, 'g_max' => 255, 'b_min' => 100, 'b_max' => 180],
            'سبز تیره' => ['r_min' => 0, 'r_max' => 60, 'g_min' => 80, 'g_max' => 150, 'b_min' => 0, 'b_max' => 70],
            'سبز زیتونی' => ['r_min' => 80, 'r_max' => 140, 'g_min' => 100, 'g_max' => 160, 'b_min' => 40, 'b_max' => 90],
            'فیروزه‌ای' => ['r_min' => 0, 'r_max' => 80, 'g_min' => 180, 'g_max' => 240, 'b_min' => 160, 'b_max' => 220],
            'سبز دریایی' => ['r_min' => 0, 'r_max' => 60, 'g_min' => 140, 'g_max' => 200, 'b_min' => 120, 'b_max' => 180],
            'آبی' => ['r_min' => 0, 'r_max' => 70, 'g_min' => 80, 'g_max' => 180, 'b_min' => 200, 'b_max' => 255],
            'آبی روشن' => ['r_min' => 120, 'r_max' => 200, 'g_min' => 180, 'g_max' => 240, 'b_min' => 230, 'b_max' => 255],
            'آبی تیره' => ['r_min' => 0, 'r_max' => 40, 'g_min' => 30, 'g_max' => 90, 'b_min' => 120, 'b_max' => 200],
            'نیلی' => ['r_min' => 40, 'r_max' => 100, 'g_min' => 60, 'g_max' => 130, 'b_min' => 140, 'b_max' => 200],
            'لاجوردی' => ['r_min' => 0, 'r_max' => 50, 'g_min' => 70, 'g_max' => 140, 'b_min' => 140, 'b_max' => 210],
            'بنفش' => ['r_min' => 140, 'r_max' => 200, 'g_min' => 60, 'g_max' => 130, 'b_min' => 180, 'b_max' => 240],
            'بنفش روشن' => ['r_min' => 180, 'r_max' => 230, 'g_min' => 130, 'g_max' => 190, 'b_min' => 210, 'b_max' => 255],
            'بنفش تیره' => ['r_min' => 80, 'r_max' => 140, 'g_min' => 30, 'g_max' => 80, 'b_min' => 110, 'b_max' => 180],
            'ارغوانی' => ['r_min' => 150, 'r_max' => 210, 'g_min' => 70, 'g_max' => 130, 'b_min' => 150, 'b_max' => 210],
            'نیلی بنفش' => ['r_min' => 100, 'r_max' => 160, 'g_min' => 50, 'g_max' => 110, 'b_min' => 140, 'b_max' => 200],
            'قهوه‌ای' => ['r_min' => 100, 'r_max' => 170, 'g_min' => 50, 'g_max' => 110, 'b_min' => 20, 'b_max' => 70],
            'قهوه‌ای روشن' => ['r_min' => 160, 'r_max' => 210, 'g_min' => 110, 'g_max' => 170, 'b_min' => 60, 'b_max' => 120],
            'قهوه‌ای تیره' => ['r_min' => 50, 'r_max' => 100, 'g_min' => 20, 'g_max' => 60, 'b_min' => 10, 'b_max' => 40],
            'بژ' => ['r_min' => 210, 'r_max' => 240, 'g_min' => 180, 'g_max' => 220, 'b_min' => 140, 'b_max' => 190],
            'کرم' => ['r_min' => 240, 'r_max' => 255, 'g_min' => 220, 'g_max' => 245, 'b_min' => 180, 'b_max' => 220],
            'سفید' => ['r_min' => 240, 'r_max' => 255, 'g_min' => 240, 'g_max' => 255, 'b_min' => 240, 'b_max' => 255],
            'سفید مایل به خاکستری' => ['r_min' => 200, 'r_max' => 239, 'g_min' => 200, 'g_max' => 239, 'b_min' => 200, 'b_max' => 239],
            'خاکستری روشن' => ['r_min' => 160, 'r_max' => 199, 'g_min' => 160, 'g_max' => 199, 'b_min' => 160, 'b_max' => 199],
            'خاکستری' => ['r_min' => 120, 'r_max' => 159, 'g_min' => 120, 'g_max' => 159, 'b_min' => 120, 'b_max' => 159],
            'خاکستری تیره' => ['r_min' => 70, 'r_max' => 119, 'g_min' => 70, 'g_max' => 119, 'b_min' => 70, 'b_max' => 119],
            'خاکستری خیلی تیره' => ['r_min' => 30, 'r_max' => 69, 'g_min' => 30, 'g_max' => 69, 'b_min' => 30, 'b_max' => 69],
            'سیاه' => ['r_min' => 0, 'r_max' => 29, 'g_min' => 0, 'g_max' => 29, 'b_min' => 0, 'b_max' => 29],
        ];
    }
    
    public function processRequest() {
        try {
            if ($this->requestMethod === 'GET') {
                return $this->processGetRequest();
            } elseif ($this->requestMethod === 'POST') {
                return $this->processPostRequest();
            } else {
                return "خطا: متد درخواست پشتیبانی نمی‌شود";
            }
        } catch (Exception $e) {
            return "خطا: " . $e->getMessage();
        }
    }
    
    private function processGetRequest() {
        if (!isset($_GET['url']) || empty($_GET['url'])) {
            return "خطا: لطفاً لینک عکس را با پارامتر url ارسال کنید";
        }
        
        $imageUrl = $_GET['url'];
        
        if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return "خطا: لینک وارد شده معتبر نیست";
        }
        
        $imageContent = @file_get_contents($imageUrl);
        if (!$imageContent) {
            return "خطا: امکان دریافت عکس از لینک وجود ندارد";
        }
        
        $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
        if (!in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $extension = 'jpg';
        }
        
        $fileName = time() . '_' . uniqid() . '_url.' . $extension;
        $this->imagePath = $this->uploadDir . '/' . $fileName;
        
        if (!file_put_contents($this->imagePath, $imageContent)) {
            return "خطا: خطا در ذخیره عکس روی سرور";
        }
        
        if (filesize($this->imagePath) > 5 * 1024 * 1024) {
            unlink($this->imagePath);
            return "خطا: حجم عکس نباید بیشتر از ۵ مگابایت باشد";
        }
        
        return $this->analyzeImage();
    }
    
    private function processPostRequest() {
        if (!isset($_FILES['image'])) {
            return "خطا: هیچ فایلی ارسال نشده است";
        }
        
        $file = $_FILES['image'];
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors = [
                UPLOAD_ERR_INI_SIZE => "حجم فایل بیشتر از حد مجاز سرور است",
                UPLOAD_ERR_FORM_SIZE => "حجم فایل بیشتر از حد مجاز فرم است",
                UPLOAD_ERR_PARTIAL => "فایل ناقص آپلود شد",
                UPLOAD_ERR_NO_FILE => "فایلی انتخاب نشده است",
            ];
            return "خطا: " . ($errors[$file['error']] ?? "خطای ناشناخته");
        }
        
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($fileInfo, $file['tmp_name']);
        finfo_close($fileInfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            return "خطا: فرمت فایل مجاز نیست. فرمت‌های مجاز: jpg, png, gif, webp";
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            return "خطا: حجم فایل نباید بیشتر از ۵ مگابایت باشد";
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = time() . '_' . uniqid() . '.' . $extension;
        $this->imagePath = $this->uploadDir . '/' . $fileName;
        
        if (!move_uploaded_file($file['tmp_name'], $this->imagePath)) {
            return "خطا: خطا در ذخیره فایل روی سرور";
        }
        
        return $this->analyzeImage();
    }
    
    private function analyzeImage() {
        try {
            $this->loadImage();
            $this->extractAdvancedFeatures();
            
            $colorAnalysis = $this->analyzeColors();
            $brightness = $this->getBrightness();
            $contrast = $this->getContrast();
            $temperature = $this->getColorTemperature();
            $sharpness = $this->getSharpness();
            $composition = $this->getColorComposition();
            $hasText = $this->detectText();
            $noiseLevel = $this->detectNoise();
            $imageType = $this->detectImageTypeAdvanced();
            $colorCount = count($composition);
            
            $result = "";
            
            $result .= "🎨 رنگ غالب: " . $colorAnalysis['dominant']['name'];
            if ($colorAnalysis['dominant']['name'] != "نامشخص") {
                $result .= " (" . $colorAnalysis['dominant']['hex'] . ")";
            }
            $result .= " - " . round($colorAnalysis['dominant']['percentage']) . "% از تصویر\n";
            
            $result .= "💡 روشنایی: " . $brightness['level'] . " - " . $brightness['value'] . "%\n";
            
            $result .= "⚡ کنتراست: " . $contrast['level'] . " - " . $contrast['value'] . "%\n";
            
            $tempIcon = ($temperature['temperature'] == "گرم") ? "🔥" : (($temperature['temperature'] == "سرد") ? "❄️" : "⚖️");
            $result .= $tempIcon . " دمای رنگ: " . $temperature['temperature'] . "\n";
            
            $sharpIcon = ($sharpness['level'] == "شارپ") ? "✨" : (($sharpness['level'] == "محو") ? "🌫️" : "📸");
            $result .= $sharpIcon . " وضوح: " . $sharpness['level'];
            if ($sharpness['level'] != "معمولی") {
                $result .= " - " . $sharpness['description'];
            }
            $result .= "\n";
            
            if ($hasText) {
                $result .= "📝 این تصویر دارای متن است\n";
            }
            
            if ($noiseLevel > 10) {
                $result .= "📊 کیفیت: " . $noiseLevel . "% نویز دارد\n";
            } elseif ($noiseLevel < 3) {
                $result .= "✨ کیفیت: بسیار تمیز و بدون نویز\n";
            }
            
            $result .= "🎯 تعداد رنگ‌های اصلی: " . $colorCount . " رنگ\n";
            
            $result .= "🖼️ نوع تصویر: " . $imageType['type'] . "\n";
            if (!empty($imageType['detail'])) {
                $result .= "   📐 " . $imageType['detail'] . "\n";
            }
            
            $grayscale = $this->isGrayscale();
            if ($grayscale['is_grayscale']) {
                $result .= "⚫ این تصویر سیاه و سفید است\n";
            } else {
                $result .= "🌈 این تصویر رنگی است";
                if ($grayscale['description'] != "تصویر تمام رنگی") {
                    $result .= " (" . $grayscale['description'] . ")";
                }
                $result .= "\n";
            }
            
            if (count($composition) > 1) {
                $result .= "📊 ترکیب رنگ:\n";
                $count = 0;
                foreach ($composition as $comp) {
                    if ($count >= 3) break;
                    if ($comp['percentage'] > 5) {
                        $result .= "   • " . $comp['name'] . ": " . round($comp['percentage']) . "%\n";
                        $count++;
                    }
                }
            }
            
            $finalDesc = [];
            if ($brightness['description'] && $brightness['description'] != "روشنایی تصویر در حد نرمال است") {
                $finalDesc[] = $brightness['description'];
            }
            if ($contrast['description'] && $contrast['description'] != "کنتراست مناسب، تصویر طبیعی است") {
                $finalDesc[] = $contrast['description'];
            }
            if ($temperature['description'] && $temperature['description'] != "تعادل رنگی مناسبی برقرار است") {
                $finalDesc[] = $temperature['description'];
            }
            
            if (!empty($finalDesc)) {
                $result .= "\n📌 " . implode(" - ", $finalDesc);
            }
            
            return $result;
            
        } catch (Exception $e) {
            return "خطا در پردازش تصویر: " . $e->getMessage();
        }
    }
    
    private function extractAdvancedFeatures() {
        $this->imageFeatures = [
            'edge_density' => 0,
            'texture_roughness' => 0,
            'color_variance' => 0,
            'saturation' => 0,
            'dominant_hue' => 0,
            'image_complexity' => 0
        ];
        
        $step = max(1, floor(min($this->width, $this->height) / 80));
        $samples = [];
        $edgeCount = 0;
        $totalSamples = 0;
        $colorVariance = 0;
        $saturationSum = 0;
        
        for ($x = $step; $x < $this->width - $step; $x += $step) {
            for ($y = $step; $y < $this->height - $step; $y += $step) {
                $rgb1 = imagecolorat($this->image, $x, $y);
                $rgb2 = imagecolorat($this->image, $x + $step, $y);
                $rgb3 = imagecolorat($this->image, $x, $y + $step);
                
                $r1 = ($rgb1 >> 16) & 0xFF;
                $g1 = ($rgb1 >> 8) & 0xFF;
                $b1 = $rgb1 & 0xFF;
                
                $r2 = ($rgb2 >> 16) & 0xFF;
                $g2 = ($rgb2 >> 8) & 0xFF;
                $b2 = $rgb2 & 0xFF;
                
                $r3 = ($rgb3 >> 16) & 0xFF;
                $g3 = ($rgb3 >> 8) & 0xFF;
                $b3 = $rgb3 & 0xFF;
                
                $brightness1 = (0.299 * $r1 + 0.587 * $g1 + 0.114 * $b1);
                $brightness2 = (0.299 * $r2 + 0.587 * $g2 + 0.114 * $b2);
                $brightness3 = (0.299 * $r3 + 0.587 * $g3 + 0.114 * $b3);
                
                if (abs($brightness1 - $brightness2) > 20 || abs($brightness1 - $brightness3) > 20) {
                    $edgeCount++;
                }
                
                $samples[] = ['r' => $r1, 'g' => $g1, 'b' => $b1];
                $totalSamples++;
                
                $max = max($r1, $g1, $b1);
                $min = min($r1, $g1, $b1);
                $saturation = $max > 0 ? (($max - $min) / $max) * 100 : 0;
                $saturationSum += $saturation;
                
                $colorVariance += abs($r1 - $g1) + abs($g1 - $b1) + abs($r1 - $b1);
            }
        }
        
        $this->imageFeatures['edge_density'] = $totalSamples > 0 ? ($edgeCount / $totalSamples) * 100 : 0;
        $this->imageFeatures['saturation'] = $totalSamples > 0 ? $saturationSum / $totalSamples : 0;
        $this->imageFeatures['color_variance'] = $totalSamples > 0 ? $colorVariance / $totalSamples : 0;
        $this->imageFeatures['image_complexity'] = $this->calculateComplexity();
    }
    
    private function calculateComplexity() {
        $uniqueColors = [];
        $step = max(1, floor(min($this->width, $this->height) / 30));
        $totalPixels = 0;
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = round((($rgb >> 16) & 0xFF) / 10) * 10;
                $g = round((($rgb >> 8) & 0xFF) / 10) * 10;
                $b = round(($rgb & 0xFF) / 10) * 10;
                $key = "{$r}_{$g}_{$b}";
                $uniqueColors[$key] = true;
                $totalPixels++;
            }
        }
        
        $colorCount = count($uniqueColors);
        $complexity = ($colorCount / ($totalPixels / 100)) * 100;
        return min(100, $complexity);
    }
    
    private function analyzeColors() {
        $colors = [];
        $totalPixels = 0;
        
        $step = max(1, floor(min($this->width, $this->height) / 150));
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $rq = round($r / 5) * 5;
                $gq = round($g / 5) * 5;
                $bq = round($b / 5) * 5;
                
                $key = "{$rq}_{$gq}_{$bq}";
                
                if (!isset($colors[$key])) {
                    $colors[$key] = [
                        'count' => 0,
                        'r' => $rq,
                        'g' => $gq,
                        'b' => $bq,
                        'name' => $this->getExactColorName($rq, $gq, $bq)
                    ];
                }
                
                $colors[$key]['count']++;
                $totalPixels++;
            }
        }
        
        uasort($colors, function($a, $b) {
            return $b['count'] - $a['count'];
        });
        
        $dominant = reset($colors);
        $dominant['percentage'] = ($dominant['count'] / $totalPixels) * 100;
        $dominant['hex'] = $this->rgbToHex($dominant['r'], $dominant['g'], $dominant['b']);
        
        return [
            'dominant' => $dominant,
            'all' => $colors,
            'total_pixels' => $totalPixels
        ];
    }
    
    private function getExactColorName($r, $g, $b) {
        $bestMatch = null;
        $bestDiff = PHP_INT_MAX;
        
        foreach ($this->colorPalette as $name => $range) {
            if ($r >= $range['r_min'] && $r <= $range['r_max'] &&
                $g >= $range['g_min'] && $g <= $range['g_max'] &&
                $b >= $range['b_min'] && $b <= $range['b_max']) {
                
                $r_center = ($range['r_min'] + $range['r_max']) / 2;
                $g_center = ($range['g_min'] + $range['g_max']) / 2;
                $b_center = ($range['b_min'] + $range['b_max']) / 2;
                
                $diff = abs($r - $r_center) + abs($g - $g_center) + abs($b - $b_center);
                
                if ($diff < $bestDiff) {
                    $bestDiff = $diff;
                    $bestMatch = $name;
                }
            }
        }
        
        if ($bestMatch) {
            return $bestMatch;
        }
        
        return $this->getApproximateColorName($r, $g, $b);
    }
    
    private function getApproximateColorName($r, $g, $b) {
        if (abs($r - $g) < 15 && abs($g - $b) < 15 && abs($r - $b) < 15) {
            $avg = ($r + $g + $b) / 3;
            if ($avg > 240) return "سفید";
            if ($avg > 200) return "خاکستری بسیار روشن";
            if ($avg > 160) return "خاکستری روشن";
            if ($avg > 120) return "خاکستری";
            if ($avg > 80) return "خاکستری تیره";
            if ($avg > 40) return "خاکستری خیلی تیره";
            return "سیاه";
        }
        
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $delta = $max - $min;
        
        if ($delta < 30) {
            $avg = ($r + $g + $b) / 3;
            if ($r > $g && $r > $b) return "خاکستری مایل به قرمز";
            if ($g > $r && $g > $b) return "خاکستری مایل به سبز";
            if ($b > $r && $b > $g) return "خاکستری مایل به آبی";
        }
        
        if ($r > $g && $r > $b) {
            $ratio = ($r - $g) / $r;
            if ($g > $b) {
                if ($ratio < 0.3) return "نارنجی روشن";
                if ($g > $r * 0.6) return "نارنجی";
                return "قرمز با ته‌رنگ نارنجی";
            } else {
                if ($b > $r * 0.6) return "صورتی بنفش";
                if ($b > $r * 0.4) return "صورتی";
                return "قرمز";
            }
        } elseif ($g > $r && $g > $b) {
            if ($r > $b) {
                return "سبز زرد";
            } else {
                return "سبز آبی";
            }
        } elseif ($b > $r && $b > $g) {
            if ($r > $g) {
                return "بنفش";
            } else {
                return "آبی";
            }
        }
        
        return "نامشخص";
    }
    
    private function getColorComposition($limit = 10) {
        $colors = [];
        $totalPixels = 0;
        
        $step = max(1, floor(min($this->width, $this->height) / 100));
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $r = round($r / 20) * 20;
                $g = round($g / 20) * 20;
                $b = round($b / 20) * 20;
                
                $key = "{$r}_{$g}_{$b}";
                
                if (!isset($colors[$key])) {
                    $colors[$key] = [
                        'count' => 0,
                        'r' => $r,
                        'g' => $g,
                        'b' => $b,
                        'name' => $this->getExactColorName($r, $g, $b)
                    ];
                }
                
                $colors[$key]['count']++;
                $totalPixels++;
            }
        }
        
        uasort($colors, function($a, $b) {
            return $b['count'] - $a['count'];
        });
        
        $result = [];
        $count = 0;
        foreach ($colors as $color) {
            if ($count >= $limit) break;
            $color['percentage'] = ($color['count'] / $totalPixels) * 100;
            $result[] = $color;
            $count++;
        }
        
        return $result;
    }
    
    private function detectText() {
        $edgeCount = 0;
        $horizontalEdges = 0;
        $verticalEdges = 0;
        $sampleCount = 0;
        $highContrastEdges = 0;
        
        $step = max(1, floor(min($this->width, $this->height) / 30));
        
        for ($x = $step; $x < $this->width - $step; $x += $step) {
            for ($y = $step; $y < $this->height - $step; $y += $step) {
                $rgb1 = imagecolorat($this->image, $x, $y);
                $rgb2 = imagecolorat($this->image, $x + $step, $y);
                $rgb3 = imagecolorat($this->image, $x, $y + $step);
                $rgb4 = imagecolorat($this->image, $x + $step, $y + $step);
                
                $b1 = (0.299 * (($rgb1 >> 16) & 0xFF) + 0.587 * (($rgb1 >> 8) & 0xFF) + 0.114 * ($rgb1 & 0xFF));
                $b2 = (0.299 * (($rgb2 >> 16) & 0xFF) + 0.587 * (($rgb2 >> 8) & 0xFF) + 0.114 * ($rgb2 & 0xFF));
                $b3 = (0.299 * (($rgb3 >> 16) & 0xFF) + 0.587 * (($rgb3 >> 8) & 0xFF) + 0.114 * ($rgb3 & 0xFF));
                $b4 = (0.299 * (($rgb4 >> 16) & 0xFF) + 0.587 * (($rgb4 >> 8) & 0xFF) + 0.114 * ($rgb4 & 0xFF));
                
                $hEdge = abs($b1 - $b2);
                $vEdge = abs($b1 - $b3);
                $dEdge = abs($b1 - $b4);
                
                if ($hEdge > 30) $horizontalEdges++;
                if ($vEdge > 30) $verticalEdges++;
                if ($hEdge > 50 || $vEdge > 50) $highContrastEdges++;
                
                if ($hEdge > 25 || $vEdge > 25) {
                    $edgeCount++;
                }
                
                $sampleCount++;
            }
        }
        
        if ($sampleCount == 0) return false;
        
        $edgeDensity = ($edgeCount / $sampleCount) * 100;
        $horRatio = ($horizontalEdges / $sampleCount) * 100;
        $verRatio = ($verticalEdges / $sampleCount) * 100;
        $highContrastRatio = ($highContrastEdges / $sampleCount) * 100;
        
        return ($edgeDensity > 10 && abs($horRatio - $verRatio) < 10 && $horRatio > 3 && $verRatio > 3 && $highContrastRatio > 2);
    }
    
    private function detectNoise() {
        $noiseCount = 0;
        $sampleCount = 0;
        
        $step = max(1, floor(min($this->width, $this->height) / 50));
        
        for ($x = $step; $x < $this->width - $step; $x += $step) {
            for ($y = $step; $y < $this->height - $step; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r1 = ($rgb >> 16) & 0xFF;
                $g1 = ($rgb >> 8) & 0xFF;
                $b1 = $rgb & 0xFF;
                
                $rgb2 = imagecolorat($this->image, $x + 1, $y);
                $r2 = ($rgb2 >> 16) & 0xFF;
                $g2 = ($rgb2 >> 8) & 0xFF;
                $b2 = $rgb2 & 0xFF;
                
                $rgb3 = imagecolorat($this->image, $x, $y + 1);
                $r3 = ($rgb3 >> 16) & 0xFF;
                $g3 = ($rgb3 >> 8) & 0xFF;
                $b3 = $rgb3 & 0xFF;
                
                $diff1 = abs($r1 - $r2) + abs($g1 - $g2) + abs($b1 - $b2);
                $diff2 = abs($r1 - $r3) + abs($g1 - $g3) + abs($b1 - $b3);
                
                if ($diff1 > 40 || $diff2 > 40) {
                    $noiseCount++;
                }
                
                $sampleCount++;
            }
        }
        
        return $sampleCount > 0 ? round(($noiseCount / $sampleCount) * 100) : 0;
    }
    
    private function loadImage() {
        $imageInfo = getimagesize($this->imagePath);
        $mime = $imageInfo['mime'];
        
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $this->image = imagecreatefromjpeg($this->imagePath);
                break;
            case 'image/png':
                $this->image = imagecreatefrompng($this->imagePath);
                break;
            case 'image/gif':
                $this->image = imagecreatefromgif($this->imagePath);
                break;
            case 'image/webp':
                $this->image = imagecreatefromwebp($this->imagePath);
                break;
            default:
                throw new Exception('فرمت تصویر پشتیبانی نمی‌شود');
        }
        
        $this->width = imagesx($this->image);
        $this->height = imagesy($this->image);
    }
    
    private function getBrightness() {
        $totalBrightness = 0;
        $pixelCount = 0;
        
        $step = max(1, floor(min($this->width, $this->height) / 80));
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $brightness = (0.299 * $r + 0.587 * $g + 0.114 * $b);
                $totalBrightness += $brightness;
                $pixelCount++;
            }
        }
        
        $avgBrightness = $totalBrightness / $pixelCount;
        $percentage = round(($avgBrightness / 255) * 100, 2);
        
        if ($percentage < 15) {
            $level = "خیلی تاریک";
            $desc = "تصویر بسیار تاریک است، جزئیات قابل تشخیص نیستند";
        } elseif ($percentage < 30) {
            $level = "تاریک";
            $desc = "تصویر تاریک است";
        } elseif ($percentage < 45) {
            $level = "نیمه تاریک";
            $desc = "تصویر نسبتاً تاریک است";
        } elseif ($percentage < 60) {
            $level = "متوسط";
            $desc = "روشنایی تصویر در حد نرمال است";
        } elseif ($percentage < 75) {
            $level = "نیمه روشن";
            $desc = "تصویر نسبتاً روشن است";
        } elseif ($percentage < 90) {
            $level = "روشن";
            $desc = "تصویر روشن و واضح است";
        } else {
            $level = "خیلی روشن";
            $desc = "تصویر بسیار روشن است";
        }
        
        return [
            "level" => $level,
            "value" => $percentage,
            "description" => $desc
        ];
    }
    
    private function getContrast() {
        $brightnessValues = [];
        $step = max(1, floor(min($this->width, $this->height) / 50));
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $brightness = (0.299 * $r + 0.587 * $g + 0.114 * $b);
                $brightnessValues[] = $brightness;
            }
        }
        
        $min = min($brightnessValues);
        $max = max($brightnessValues);
        $contrast = $max - $min;
        $contrastPercentage = round(($contrast / 255) * 100, 2);
        
        if ($contrastPercentage < 10) {
            $level = "خیلی کم";
            $desc = "کنتراست بسیار پایین، تصویر یکنواخت است";
        } elseif ($contrastPercentage < 25) {
            $level = "کم";
            $desc = "کنتراست پایین، تصویر مات است";
        } elseif ($contrastPercentage < 45) {
            $level = "متوسط";
            $desc = "کنتراست مناسب، تصویر طبیعی است";
        } elseif ($contrastPercentage < 65) {
            $level = "خوب";
            $desc = "کنتراست خوب، تصویر واضح است";
        } else {
            $level = "بالا";
            $desc = "کنتراست بالا، تصویر شارپ است";
        }
        
        return [
            "level" => $level,
            "value" => $contrastPercentage,
            "description" => $desc
        ];
    }
    
    private function getColorTemperature() {
        $totalR = 0;
        $totalG = 0;
        $totalB = 0;
        $pixelCount = 0;
        
        $step = max(1, floor(min($this->width, $this->height) / 60));
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $totalR += $r;
                $totalG += $g;
                $totalB += $b;
                $pixelCount++;
            }
        }
        
        $avgR = $totalR / $pixelCount;
        $avgG = $totalG / $pixelCount;
        $avgB = $totalB / $pixelCount;
        
        $rbRatio = ($avgR + 1) / ($avgB + 1);
        $rgRatio = ($avgR + 1) / ($avgG + 1);
        $gbRatio = ($avgG + 1) / ($avgB + 1);
        
        if ($rbRatio > 1.4 && $rgRatio > 1.1) {
            $temperature = "خیلی گرم";
            $desc = "رنگ‌های قرمز و نارنجی بسیار غالب هستند";
        } elseif ($rbRatio > 1.2) {
            $temperature = "گرم";
            $desc = "رنگ‌های گرم غالب هستند";
        } elseif ($rbRatio < 0.7 && $gbRatio < 0.9) {
            $temperature = "خیلی سرد";
            $desc = "رنگ‌های آبی و بنفش بسیار غالب هستند";
        } elseif ($rbRatio < 0.9) {
            $temperature = "سرد";
            $desc = "رنگ‌های سرد غالب هستند";
        } else {
            $temperature = "خنثی";
            $desc = "تعادل رنگی مناسبی برقرار است";
        }
        
        return [
            "temperature" => $temperature,
            "description" => $desc,
            "rb_ratio" => round($rbRatio, 2)
        ];
    }
    
    private function getSharpness() {
        $edgeCount = 0;
        $step = max(1, floor(min($this->width, $this->height) / 60));
        
        for ($x = $step; $x < $this->width - $step; $x += $step) {
            for ($y = $step; $y < $this->height - $step; $y += $step) {
                $rgb1 = imagecolorat($this->image, $x, $y);
                $rgb2 = imagecolorat($this->image, $x + $step, $y);
                $rgb3 = imagecolorat($this->image, $x, $y + $step);
                $rgb4 = imagecolorat($this->image, $x + $step, $y + $step);
                
                $b1 = (0.299 * (($rgb1 >> 16) & 0xFF) + 0.587 * (($rgb1 >> 8) & 0xFF) + 0.114 * ($rgb1 & 0xFF));
                $b2 = (0.299 * (($rgb2 >> 16) & 0xFF) + 0.587 * (($rgb2 >> 8) & 0xFF) + 0.114 * ($rgb2 & 0xFF));
                $b3 = (0.299 * (($rgb3 >> 16) & 0xFF) + 0.587 * (($rgb3 >> 8) & 0xFF) + 0.114 * ($rgb3 & 0xFF));
                $b4 = (0.299 * (($rgb4 >> 16) & 0xFF) + 0.587 * (($rgb4 >> 8) & 0xFF) + 0.114 * ($rgb4 & 0xFF));
                
                $edgeStrength = max(abs($b1 - $b2), abs($b1 - $b3), abs($b1 - $b4));
                
                if ($edgeStrength > 20) {
                    $edgeCount += $edgeStrength / 255;
                }
            }
        }
        
        $totalSamples = (($this->width / $step) * ($this->height / $step));
        $sharpnessScore = $totalSamples > 0 ? ($edgeCount / $totalSamples) * 100 : 0;
        
        if ($sharpnessScore < 5) {
            $level = "خیلی محو";
            $desc = "تصویر بسیار تار و بدون جزئیات است";
        } elseif ($sharpnessScore < 10) {
            $level = "محو";
            $desc = "تصویر وضوح کمی دارد، احتمالاً تار است";
        } elseif ($sharpnessScore < 18) {
            $level = "معمولی";
            $desc = "وضوح تصویر در حد قابل قبول است";
        } elseif ($sharpnessScore < 28) {
            $level = "خوب";
            $desc = "تصویر وضوح خوبی دارد";
        } else {
            $level = "شارپ";
            $desc = "تصویر بسیار واضح و شارپ است";
        }
        
        return [
            "level" => $level,
            "value" => round($sharpnessScore, 2),
            "description" => $desc
        ];
    }
    
    private function isGrayscale() {
        $colorVariation = 0;
        $pixelCount = 0;
        $step = max(1, floor(min($this->width, $this->height) / 60));
        
        for ($x = 0; $x < $this->width; $x += $step) {
            for ($y = 0; $y < $this->height; $y += $step) {
                $rgb = imagecolorat($this->image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $variation = max(abs($r - $g), abs($g - $b), abs($r - $b));
                $colorVariation += $variation;
                $pixelCount++;
            }
        }
        
        $avgVariation = $pixelCount > 0 ? $colorVariation / $pixelCount : 0;
        
        if ($avgVariation < 3) {
            return [
                "is_grayscale" => true,
                "description" => "کاملاً سیاه و سفید"
            ];
        } elseif ($avgVariation < 8) {
            return [
                "is_grayscale" => true,
                "description" => "سیاه و سفید با کیفیت بالا"
            ];
        } elseif ($avgVariation < 15) {
            return [
                "is_grayscale" => false,
                "description" => "عمدتاً خاکستری با رنگ‌های محدود"
            ];
        } elseif ($avgVariation < 25) {
            return [
                "is_grayscale" => false,
                "description" => "ترکیبی از رنگ و خاکستری"
            ];
        } else {
            return [
                "is_grayscale" => false,
                "description" => "تصویر تمام رنگی"
            ];
        }
    }
    
    private function detectImageTypeAdvanced() {
        $width = $this->width;
        $height = $this->height;
        $ratio = $width / $height;
        $area = $width * $height;
        
        $edgeDensity = $this->imageFeatures['edge_density'];
        $saturation = $this->imageFeatures['saturation'];
        $complexity = $this->imageFeatures['image_complexity'];
        
        $type = "";
        $detail = "";
        
        if ($ratio > 2.5) {
            $type = "سینمایی عریض";
            $detail = "نسبت ابعاد {$ratio}:1 - مناسب برای فیلم و پانوراما";
        } elseif ($ratio > 1.8) {
            $type = "پانوراما";
            $detail = "نسبت ابعاد {$ratio}:1 - چشم‌انداز وسیع";
        } elseif ($ratio > 1.3) {
            $type = "چشم‌انداز";
            $detail = "نسبت ابعاد {$ratio}:1 - تصویر افقی استاندارد";
        } elseif ($ratio > 0.8) {
            if (abs($ratio - 1) < 0.05) {
                $type = "مربعی";
                $detail = "نسبت ابعاد 1:1 - تصویر کاملاً مربعی";
            } else {
                $type = "نزدیک به مربع";
                $detail = "نسبت ابعاد {$ratio}:1 - تقریباً مربعی";
            }
        } elseif ($ratio > 0.6) {
            $type = "پرتره";
            $detail = "نسبت ابعاد {$ratio}:1 - تصویر عمودی استاندارد";
        } elseif ($ratio > 0.4) {
            $type = "عمودی باریک";
            $detail = "نسبت ابعاد {$ratio}:1 - تصویر عمودی کشیده";
        } else {
            $type = "عمودی خیلی باریک";
            $detail = "نسبت ابعاد {$ratio}:1 - بسیار کشیده و عمودی";
        }
        
        if ($area < 10000) {
            $detail .= " - تصویر کوچک";
        } elseif ($area < 50000) {
            $detail .= " - اندازه متوسط";
        } elseif ($area < 200000) {
            $detail .= " - اندازه بزرگ";
        } else {
            $detail .= " - تصویر بسیار بزرگ";
        }
        
        if ($edgeDensity > 20) {
            $detail .= " - دارای جزئیات زیاد";
        } elseif ($edgeDensity < 5) {
            $detail .= " - دارای جزئیات کم";
        }
        
        if ($saturation > 60) {
            $detail .= " - رنگ‌های اشباع شده";
        } elseif ($saturation < 20) {
            $detail .= " - رنگ‌های ملایم";
        }
        
        if ($complexity > 60) {
            $detail .= " - پیچیده";
        } elseif ($complexity < 20) {
            $detail .= " - ساده";
        }
        
        return [
            'type' => $type,
            'detail' => $detail,
            'ratio' => $ratio,
            'area' => $area
        ];
    }
    
    private function rgbToHex($r, $g, $b) {
        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }
    
    public function cleanOldFiles($hours = 24) {
        $files = glob($this->uploadDir . '/*');
        $now = time();
        
        foreach ($files as $file) {
            if (is_file($file)) {
                if ($now - filemtime($file) > $hours * 3600) {
                    unlink($file);
                }
            }
        }
    }
    
    public function __destruct() {
        if ($this->image) {
            imagedestroy($this->image);
        }
    }
}

$analyzer = new ImageAnalyzerAPI();
$analyzer->cleanOldFiles(24);
echo $analyzer->processRequest();
?>
