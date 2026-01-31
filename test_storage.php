<?php
// Test script untuk debug upload gambar
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

echo "Storage path: " . storage_path() . "\n";
echo "Public path: " . public_path() . "\n";
echo "Storage disk public path: " . storage_path('app/public') . "\n";
echo "Public storage symlink: " . public_path('storage') . "\n";

// Cek apakah symlink valid
if (is_link(public_path('storage'))) {
    echo "✓ Symlink exists\n";
    echo "Symlink target: " . readlink(public_path('storage')) . "\n";
} else {
    echo "✗ Symlink does not exist\n";
}

// Cek folder pengaduan
$pengaduanPath = public_path('storage/pengaduan');
echo "\nPengaduan folder path: $pengaduanPath\n";
echo "Folder exists: " . (is_dir($pengaduanPath) ? 'Yes' : 'No') . "\n";
echo "Folder writable: " . (is_writable($pengaduanPath) ? 'Yes' : 'No') . "\n";

// List files
if (is_dir($pengaduanPath)) {
    $files = array_diff(scandir($pengaduanPath), ['.', '..']);
    echo "Files in folder: " . count($files) . "\n";
    if (count($files) > 0) {
        echo "Sample files:\n";
        foreach (array_slice($files, 0, 3) as $f) {
            echo "  - $f\n";
        }
    }
}
?>
