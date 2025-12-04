<?php
require_once 'config/database.php';

try {
    // Add new columns if they don't exist
    $pdo->exec("ALTER TABLE services ADD COLUMN slug VARCHAR(100) AFTER title");
    $pdo->exec("ALTER TABLE services ADD COLUMN hero_image VARCHAR(255) AFTER icon");
    $pdo->exec("ALTER TABLE services ADD COLUMN project_category VARCHAR(50) AFTER hero_image");
    
    echo "Columns added successfully.<br>";
} catch (PDOException $e) {
    echo "Columns might already exist or error: " . $e->getMessage() . "<br>";
}

try {
    // Update data
    $sql = "UPDATE services SET 
            slug = CASE 
                WHEN title = 'Web Development' THEN 'web-development'
                WHEN title = 'UI/UX Design' THEN 'ui-ux-design'
                WHEN title = 'Digital Marketing' THEN 'digital-marketing'
                ELSE slug
            END,
            project_category = CASE 
                WHEN title = 'Web Development' THEN 'Website'
                WHEN title = 'UI/UX Design' THEN 'UI/UX Design'
                WHEN title = 'Digital Marketing' THEN 'Branding'
                ELSE project_category
            END,
            hero_image = CASE 
                WHEN title = 'Web Development' THEN 'https://placehold.co/1200x800/f3f4f6/6d28d9?text=Web+Development+Showcase'
                WHEN title = 'UI/UX Design' THEN 'https://placehold.co/1200x800/f3f4f6/db2777?text=UI+UX+Showcase'
                WHEN title = 'Digital Marketing' THEN 'https://placehold.co/1200x800/f3f4f6/2563eb?text=Marketing+Showcase'
                ELSE hero_image
            END
            WHERE title IN ('Web Development', 'UI/UX Design', 'Digital Marketing')";
            
    $pdo->exec($sql);
    echo "Data updated successfully.";
} catch (PDOException $e) {
    echo "Error updating data: " . $e->getMessage();
}
?>
