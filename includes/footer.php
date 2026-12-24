</main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Brand & Mission -->
                <div class="footer-brand">
                    <a href="index.php" class="brand brand-light" aria-label="CovoitGo — Retour à l'accueil">
                        <span class="brand-icon" aria-hidden="true">
                            <i data-lucide="car-front"></i>
                        </span>
                        <span class="brand-text">Covoit<span>Go</span></span>
                    </a>
                    <p class="footer-description">
                        La plateforme marocaine de covoiturage pensée pour voyager sereinement, réduire vos frais de route et relier les grandes villes du Royaume.
                    </p>
                    <div class="footer-trust-badge">
                        <i data-lucide="shield-check" aria-hidden="true"></i>
                        <span>Communauté vérifiée au Maroc</span>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="footer-column">
                    <h3 class="footer-heading">Navigation</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="index.php#destinations">Destinations populaires</a></li>
                        <li><a href="index.php#trajets">Trajets disponibles</a></li>
                        <li><a href="index.php#comment-ca-marche">Comment ça marche</a></li>
                        <li><a href="index.php#avantages">Avantages</a></li>
                    </ul>
                </div>

                <!-- Member Space -->
                <div class="footer-column">
                    <h3 class="footer-heading">Espace membre</h3>
                    <ul class="footer-links">
                        <li><a href="login.php">Connexion</a></li>
                        <li><a href="register.php">Créer un compte</a></li>
                        <li><a href="register.php?type=driver">Devenir conducteur</a></li>
                        <li><a href="register.php?type=passenger">Voyager en passager</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="footer-column">
                    <h3 class="footer-heading">Contact</h3>
                    <ul class="footer-contact">
                        <li>
                            <i data-lucide="map-pin" aria-hidden="true"></i>
                            <span>Casablanca, Maroc</span>
                        </li>
                        <li>
                            <i data-lucide="mail" aria-hidden="true"></i>
                            <a href="mailto:contact@covoitgo.ma">contact@covoitgo.ma</a>
                        </li>
                        <li>
                            <i data-lucide="phone" aria-hidden="true"></i>
                            <a href="tel:+212522000000">+212 5 22 00 00 00</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> CovoitGo Maroc. Tous droits réservés.</p>
                <div class="footer-legal">
                    <a href="#conditions">Conditions d'utilisation</a>
                    <a href="#confidentialite">Confidentialité</a>
                    <a href="#aide">Centre d'aide</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Lucide Icons CDN & main JavaScript (defer preserves execution order) -->
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="../assets/js/main.js" defer></script>
</body>
</html>