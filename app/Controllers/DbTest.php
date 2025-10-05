<?php

namespace App\Controllers;

class DbTest extends BaseController
{
    public function index()
    {
        try {
            // Test database connection
            $db = \Config\Database::connect();
            
            // Try to get database info
            echo "<h2>Database Connection Test</h2>";
            echo "<p>Database connected successfully!</p>";
            echo "<p>Database name: " . $db->getDatabase() . "</p>";
            
            // Check if tb_gi table exists
            if ($db->tableExists('tb_gi')) {
                echo "<p>✅ Table 'tb_gi' exists</p>";
                
                // Try to count rows in tb_gi
                $query = $db->query("SELECT COUNT(*) as total FROM tb_gi");
                $result = $query->getResult();
                echo "<p>Total rows in tb_gi: " . $result[0]->total . "</p>";
            } else {
                echo "<p>❌ Table 'tb_gi' does not exist</p>";
                
                // List all tables
                $tables = $db->listTables();
                echo "<p>Available tables: " . implode(', ', $tables) . "</p>";
            }
            
        } catch (\Exception $e) {
            echo "<h2>Database Connection Error</h2>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
    }
}