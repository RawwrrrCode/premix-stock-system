<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function testDb()
{
    $db = \Config\Database::connect();
    echo $db->getDatabase(); // harusnya keluar: db_premix
}
}
