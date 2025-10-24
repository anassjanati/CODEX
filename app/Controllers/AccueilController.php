<?php
// app/Controllers/AccueilController.php

class AccueilController {
    public static function index() {
        // ici tu peux préparer des stats, ou recevoir query params si besoin
        require __DIR__ . '/../../views/accueil.php';
    }
}
