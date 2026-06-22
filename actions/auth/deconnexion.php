<?php

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../functions/auth.php';
require_once __DIR__ . '/../../functions/helpers.php';

logout_user();
flash('success', 'Vous etes deconnecte.');
redirect_to('accueil');
