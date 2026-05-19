<?php

function confessToYuXian($you) {
    $myHeart = [
        'status' => 'searching',
        'owner'  => 'none',
        'love_intensity' => 0
    ];

    $target = '羽賢';

    if ($you === $target) {
        $myHeart['status'] = 'connected';
        $myHeart['owner']  = '羽賢';
        
        while ($myHeart['status'] === 'connected') {
            $myHeart['love_intensity']++;
            
            echo "【系統提示】對羽賢的喜歡正在無限遞增... 目前強度： " . $myHeart['love_intensity'] . "<br>";
            echo "「遇見你之後，我所有的執行緒都被你佔滿了。」<br>";
            echo "「你是我程式碼裡唯一的 return，沒有你，我的世界就只是無窮的等待。」<br>";
            
            try {
                $future = ['你', '我', '一輩子'];
                print_r($future);
            } catch (Exception $e) {

            }
            

            echo "<hr>❤️ 連線狀態：永不逾時 (Timeout: Infinite) ❤️<br><br>";
            
            if ($myHeart['love_intensity'] >= 5201314) {
                echo "愛你直到系統記憶體溢位。";
                break; 
            }
        }
    } else {
        return "403 Forbidden: 我的心只對羽賢開放。";
    }
}

confessToYuXian('羽賢');
?>