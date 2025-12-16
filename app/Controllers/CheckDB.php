<?php

namespace App\Controllers;

class CheckDB extends BaseController
{
    public function index()
    {
        try {
            $db = \Config\Database::connect();
            $query = $db->query("SELECT 1");

            if ($query) {
                echo "✅ Database connection SUCCESSFUL";
            }
        } catch (\Throwable $e) {
            echo "❌ DB ERROR: <pre>" . $e->getMessage() . "</pre>";
        }
    }
}
