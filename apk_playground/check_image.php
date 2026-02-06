<?php
$p = \App\Models\Playground::where('name', 'like', '%Steven Susanto%')->first();
if ($p) {
    echo "Playground found: " . $p->name . "\n";
    echo "Image path: " . $p->image . "\n";
    if ($p->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($p->image)) {
        echo "File exists in storage.\n";
    } else {
        echo "File DOES NOT exist in storage.\n";
    }
} else {
    echo "Playground not found.\n";
}
