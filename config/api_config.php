<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

// Plant.id API configuration
define('PLANT_ID_API_KEY', getenv('PLANT_ID_API_KEY') ?: 'hMl8aJb2L0yszvO1h5GWNOddqk9Kui40EmeFPF7uX6grIAdae0');

// Google API configuration
define('GOOGLE_API_KEY', getenv('GOOGLE_API_KEY') ?: 'AIzaSyCSr8mwPFG8SshbcFuJ9Nu9PmEkBBNxMM0');
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');

?> 