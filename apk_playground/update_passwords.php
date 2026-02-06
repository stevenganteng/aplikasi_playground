$users = \App\Models\User::all();
$count = 0;
foreach($users as $user) {
    $user->password = \Illuminate\Support\Facades\Hash::make('12345');
    $user->save();
    $count++;
}
echo "SUCCESS: Updated password for $count users to '12345'.\n";
exit;
