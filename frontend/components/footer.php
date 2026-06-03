<script src="/js/disable-devtools.js"></script>

<style>
/* ===== FOOTER (ธีมฌาปนกิจ: น้ำเงินกรมท่าตัดทอง) ===== */
.footer {
    margin-left: 240px;            /* เว้นพื้นที่ sidebar บนเดสก์ท็อป */
    background: #172238;
    color: #d8dde8;
    border-top: 3px solid #c9a24b; /* เส้นทองด้านบน */
    transition: margin-left 0.3s ease;
}

/* ตอน sidebar ถูกยุบ ให้ footer ขยายเต็มความกว้าง */
.content.expanded ~ .footer,
body.sidebar-collapsed .footer {
    margin-left: 0;
}

.footer-content {
    max-width: 1100px;
    margin: 0 auto;
    padding: 18px 24px;
    text-align: center;
    line-height: 1.6;
}

.footer-content span {
    font-size: 14px;
    color: #d8dde8;
}

/* ===== TABLET (≤ 1024px) ===== */
@media (max-width: 1024px) {
    .footer {
        margin-left: 0;            /* ไม่เว้นที่ sidebar */
    }
}

/* ===== MOBILE (≤ 768px) ===== */
@media (max-width: 768px) {
    .footer {
        margin-left: 0;
    }

    .footer-content {
        padding: 14px 16px;
    }

    .footer-content span {
        font-size: 12px;
    }
}
</style>

<footer class="footer">
    <div class="footer-content">
        <span>กรมพัฒนาที่ดิน ถนนพหลโยธิน แขวงลาดยาว เขตจตุจักร กรุงเทพฯ 10900 โทร. 1760 ต่อ 1275</span>
    </div>
</footer>