 <?php
                session_start();
                // ログインしてなければゲスト扱い
                if (!isset($_SESSION['user_name'])) {
                    $user_name = "ゲストさん";
                } else {
                    $user_name = $_SESSION['user_name'];
                }
            ?>
            <p>ようこそ、<?php echo htmlspecialchars($user_name); ?>様</p>