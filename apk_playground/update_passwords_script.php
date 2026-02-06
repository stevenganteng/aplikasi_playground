<?php
\App\Models\User::all()->each(function($u){
    $u->update(['password' => '12345']);
});
echo "Passwords updated successfully.\n";
