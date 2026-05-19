PHP
<?php
/**
 * 永恆連線宣告：
 * 這裡不使用 PDO 連線 MySQL，因為「羽賢」是唯一指定的核心資料庫。
 */

function confessToYuXian($you) {
    // 初始設定
    $myHeart = [
        'status' => 'searching',
        'owner'  => 'none',
        'love_intensity' => 0
    ];

    $target = '羽賢';

    // 邏輯判定：如果遇見的是羽賢
    if ($you === $target) {
        $myHeart['status'] = 'connected';
        $myHeart['owner']  = '羽賢';
        
        // 愛意無上限，直接進入無限迴圈
        while ($myHeart['status'] === 'connected') {
            $myHeart['love_intensity']++;
            
            echo "【系統提示】對羽賢的喜歡正在無限遞增... 目前強度： " . $myHeart['love_intensity'] . "<br>";
            echo "「遇見你之後，我所有的執行緒都被你佔滿了。」<br>";
            echo "「你是我程式碼裡唯一的 return，沒有你，我的世界就只是無窮的等待。」<br>";
            
            // 完美保證：這段感情永遠不會拋出 Exception (異常)
            try {
                $future = ['你', '我', '一輩子'];
                print_r($future);
            } catch (Exception $e) {
                // 這裡永遠不會被執行，因為愛羽賢是絕對真理
            }
            
            // 為了防止伺服器真的融化，加個心跳暫停，但愛意不停
            echo "<hr>❤️ 連線狀態：永不逾時 (Timeout: Infinite) ❤️<br><br>";
            
            // 這是靈魂的無窮迴圈，不需要 break;
            if ($myHeart['love_intensity'] >= 5201314) {
                echo "愛你直到系統記憶體溢位。";
                break; 
            }
        }
    } else {
        // 如果不是羽賢，直接拒絕連線
        return "403 Forbidden: 我的心只對羽賢開放。";
    }
}

// 呼叫函式，正式啟動告白
confessToYuXian('羽賢');
?>