    </main>

    <!-- Chatbot Widget -->
    <?php include BASE_PATH . 'views/chatbot/widget.php'; ?>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h4><i class="fas fa-book-open"></i> BookStore</h4>
                    <p style="font-size:.88rem;">Hệ thống bán sách trực tuyến với Chatbot AI hỗ trợ tra cứu, giúp bạn tìm được cuốn sách phù hợp nhất.</p>
                </div>
                <div>
                    <h4>Liên kết nhanh</h4>
                    <ul>
                        <li><a href="<?= url('book', 'home') ?>">Trang chủ</a></li>
                        <li><a href="<?= url('book', 'search') ?>">Tìm kiếm sách</a></li>
                        <li><a href="<?= url('order', 'cart') ?>">Giỏ hàng</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Hỗ trợ</h4>
                    <ul>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Phương thức thanh toán</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Liên hệ</h4>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> TP.Thái Nguyên, Việt Nam</li>
                        <li><i class="fas fa-phone"></i> 0123 456 789</li>
                        <li><i class="fas fa-envelope"></i> tranducmanh04@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; 2026 Trần Đức Mạnh
            </div>
        </div>
    </footer>

    <script src="<?= BASE_URL ?>public/js/main.js?v=<?= time() ?>"></script>
    <script src="<?= BASE_URL ?>public/js/chatbot.js?v=<?= time() ?>"></script>
</body>
</html>
