    <header>
            <nav id="siteNav" class="siteNav">
                <div class="hednavIcon"></div>
                <ul>
                    <li><a href="index.php">top</a></li>
                    <li><a href="mypage.php">マイページ</a></li>
                    <li><a href="products.php">商品一覧</a></li>
                    <li><a href="#">よくある質問</a></li>
                    <li><a href="#">問い合わせ</a></li>
                    <li><a href="#">当サイトのポリシー</a></li>
                </ul>
            </nav>
        <div class=headerCon>    
            <button id="menuToggle" class="hamburger" aria-expanded="false" aria-label="メニューを開く"></button>
            <div id="scrim" class="scrim" aria-hidden="true"></div>
            <a href="index.php" class="headIcon"></a>
              <div class="headerBox">
                    <a href="loginForm.php">
                        <div id="login" class="loginBox">
                            <img src="images/login.svg" alt="ログインボタン">
                            <span>ログイン</span>
                        </div>
                    </a>
                    <a href="cart.php">
                        <div id="cart" class="cartBox">
                            <img src="images/cart.svg" alt="カートボタン">
                            <span>カート</span>
                        </div>
                    </a>
              </div>   
        </div>
        <div class="search">
            <form action="item.php" method="post">
                <input type="submit" aria-label="検索" value="">
                <input type="text" name="keyword">   
            </form>
        </div>   
    </header>
    