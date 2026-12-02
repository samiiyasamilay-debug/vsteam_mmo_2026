VS_Team CMS Version 2.0
========================

មុខងារថ្មី
- Media Library: upload JPG, PNG, GIF, WEBP និង PDF (អតិបរមា 5MB)
- Pages: បង្កើត កែប្រែ លុប និង Draft/Published
- Theme Customization: Website name, tagline, brand color, admin theme preference
- User Management: បង្កើតអ្នកប្រើប្រាស់ និងកំណត់ Admin/Editor (Admin only)
- Dashboard និង Posts ពី Version 1.0
- Password hashing, prepared SQL statements, CSRF token, upload MIME validation

ដំឡើងថ្មី
1. បង្កើត MySQL database ឈ្មោះ vs_team_cms។
2. Import schema.sql (ប្រើ migration_v2.sql ជំនួស schema.sql ប្រសិនបើដំឡើងថ្មី)។
3. កែ DB_HOST, DB_NAME, DB_USER, DB_PASS ក្នុង config.php។
4. Upload files ទាំងអស់ទៅ public_html ឬ subfolder។
5. បើក setup.php ដើម្បីបង្កើត Admin។
6. លុប setup.php ភ្លាមៗបន្ទាប់ពីបង្កើត Admin។
7. ចូល login.php។

Upgrade ពី Version 1.0
1. Backup database និង files ទាំងអស់ជាមុន។
2. Upload files Version 2.0 ដោយរក្សាទុក uploads/។
3. កុំ overwrite config.php មុនពេលចម្លង database credentials ចាស់។
4. Import migration_v2.sql ក្នុង database vs_team_cms ដែលមានស្រាប់។
5. ចូល Dashboard វិញ។

តម្រូវការ
- PHP 8.0+ (finfo, PDO MySQL, file uploads)
- MySQL 5.7+ ឬ MariaDB 10.4+
- HTTPS គួរតែបើកលើ domain។

សំខាន់
- Media upload ទទួលតែ image និង PDF ដែលបានអនុញ្ញាត។
- uploads/.htaccess បិទ PHP execution លើ Apache; សូមកំណត់ hosting មិនឱ្យ execute script ក្នុង uploads ដែរ ប្រសិនបើប្រើ Nginx។
- Editor មិនអាចគ្រប់គ្រង Users ឬ Appearance បាន។
- Theme customization កំណត់ការកំណត់ និងពណ៌សម្រាប់ការរួមបញ្ចូលជាមួយ frontend theme។ វាមិនមែនជា drag-and-drop visual builder ទេ។
- Version 2.0 មិនទាន់មាន public-facing theme renderer, password reset, page blocks drag/drop, image crop ឬ audit log។
- សូមកំណត់ PHP upload_max_filesize និង post_max_size យ៉ាងហោចណាស់ 5M។
