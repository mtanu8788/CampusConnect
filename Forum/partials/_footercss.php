<?php 
echo '.site-footer {
    background: linear-gradient(135deg, #1f51ff, #9eafff);
    color: #ffffff;
    padding: 60px 0;
    font-size: 16px;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    gap: 30px;
    flex-wrap: wrap;
}

.footer-section {
    margin: 20px 0;
}

.footer-section h4 {
    margin-bottom: 20px;
    font-size: 18px;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
}

.social-icons a {
    display: inline-block;
    margin-right: 10px;
    color: #ffffff;
    font-size: 24px;
    transition: color 0.3s ease;
}

.social-icons a:hover {
    color: #dedede;
    transform: scale(1.1);
}

.about-us,
.contact-info {
    flex: 1;
}

@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .about-us,
    .contact-info {
        max-width: 80%;
    }

    .follow-us {
        margin-top: 20px;
    }
}';
?>