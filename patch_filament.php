<?php

$resourcesPath = __DIR__ . '/app/Filament/Resources/';

$resources = [
    'ServiceResource',
    'ServicePackageResource',
    'GalleryItemResource',
    'TestimonialResource',
    'HeroSliderResource',
    'FaqResource',
    'WebsiteSettingResource',
];

foreach ($resources as $resource) {
    $resourceFile = $resourcesPath . $resource . '.php';
    if (file_exists($resourceFile)) {
        $content = file_get_contents($resourceFile);
        
        // Add Translatable trait to Resource
        if (strpos($content, 'use Filament\Resources\Concerns\Translatable;') === false) {
            $content = str_replace(
                'use Filament\Resources\Resource;',
                "use Filament\Resources\Resource;\nuse Filament\Resources\Concerns\Translatable;",
                $content
            );
            $content = str_replace(
                "extends Resource\n{",
                "extends Resource\n{\n    use Translatable;\n",
                $content
            );
        }

        // Change Textarea to TextInput for specific fields and add SpatieMediaLibraryFileUpload
        $content = str_replace("Forms\Components\Textarea::make('title')", "Forms\Components\TextInput::make('title')", $content);
        $content = str_replace("Forms\Components\Textarea::make('slug')", "Forms\Components\TextInput::make('slug')", $content);
        $content = str_replace("Forms\Components\Textarea::make('client_name')", "Forms\Components\TextInput::make('client_name')", $content);
        $content = str_replace("Forms\Components\Textarea::make('seo_title')", "Forms\Components\TextInput::make('seo_title')", $content);

        // Add media library upload field based on resource type
        if ($resource === 'ServiceResource') {
            if (strpos($content, 'SpatieMediaLibraryFileUpload') === false) {
                $content = str_replace(
                    "Forms\Components\TextInput::make('starting_price')",
                    "\\Filament\\Forms\\Components\\SpatieMediaLibraryFileUpload::make('gallery')->collection('services_gallery')->multiple()->reorderable(),\n                Forms\Components\TextInput::make('starting_price')",
                    $content
                );
            }
        } elseif ($resource === 'GalleryItemResource') {
            if (strpos($content, 'SpatieMediaLibraryFileUpload') === false) {
                $content = str_replace(
                    "Forms\Components\TextInput::make('title')",
                    "\\Filament\\Forms\\Components\\SpatieMediaLibraryFileUpload::make('images')->collection('gallery_items_images')->multiple()->reorderable(),\n                Forms\Components\TextInput::make('title')",
                    $content
                );
            }
        }

        file_put_contents($resourceFile, $content);

        // Update Pages
        $pagesDir = $resourcesPath . $resource . '/Pages/';
        $pages = scandir($pagesDir);
        foreach ($pages as $page) {
            if ($page === '.' || $page === '..') continue;
            $pageFile = $pagesDir . $page;
            $pageContent = file_get_contents($pageFile);

            if (strpos($page, 'List') === 0) {
                if (strpos($pageContent, 'ListRecords\Concerns\Translatable') === false) {
                    $pageContent = str_replace(
                        'use Filament\Resources\Pages\ListRecords;',
                        "use Filament\Resources\Pages\ListRecords;\nuse Filament\Resources\Pages\ListRecords\Concerns\Translatable;",
                        $pageContent
                    );
                    $pageContent = str_replace(
                        "extends ListRecords\n{",
                        "extends ListRecords\n{\n    use Translatable;\n",
                        $pageContent
                    );
                    if (strpos($pageContent, 'getHeaderActions') === false) {
                        $pageContent = str_replace(
                            "    protected static string \$resource",
                            "    protected static string \$resource;\n\n    protected function getHeaderActions(): array\n    {\n        return [\n            \\Filament\\Actions\\LocaleSwitcher::make(),\n            \\Filament\\Actions\\CreateAction::make(),\n        ];\n    }\n",
                            $pageContent
                        );
                    }
                }
            } elseif (strpos($page, 'Create') === 0) {
                if (strpos($pageContent, 'CreateRecord\Concerns\Translatable') === false) {
                    $pageContent = str_replace(
                        'use Filament\Resources\Pages\CreateRecord;',
                        "use Filament\Resources\Pages\CreateRecord;\nuse Filament\Resources\Pages\CreateRecord\Concerns\Translatable;",
                        $pageContent
                    );
                    $pageContent = str_replace(
                        "extends CreateRecord\n{",
                        "extends CreateRecord\n{\n    use Translatable;\n",
                        $pageContent
                    );
                    if (strpos($pageContent, 'getHeaderActions') === false) {
                        $pageContent = str_replace(
                            "    protected static string \$resource",
                            "    protected static string \$resource;\n\n    protected function getHeaderActions(): array\n    {\n        return [\n            \\Filament\\Actions\\LocaleSwitcher::make(),\n        ];\n    }\n",
                            $pageContent
                        );
                    }
                }
            } elseif (strpos($page, 'Edit') === 0) {
                if (strpos($pageContent, 'EditRecord\Concerns\Translatable') === false) {
                    $pageContent = str_replace(
                        'use Filament\Resources\Pages\EditRecord;',
                        "use Filament\Resources\Pages\EditRecord;\nuse Filament\Resources\Pages\EditRecord\Concerns\Translatable;",
                        $pageContent
                    );
                    $pageContent = str_replace(
                        "extends EditRecord\n{",
                        "extends EditRecord\n{\n    use Translatable;\n",
                        $pageContent
                    );
                    if (strpos($pageContent, 'getHeaderActions') === false) {
                        $pageContent = str_replace(
                            "    protected static string \$resource",
                            "    protected static string \$resource;\n\n    protected function getHeaderActions(): array\n    {\n        return [\n            \\Filament\\Actions\\LocaleSwitcher::make(),\n            \\Filament\\Actions\\DeleteAction::make(),\n        ];\n    }\n",
                            $pageContent
                        );
                    }
                }
            }
            file_put_contents($pageFile, $pageContent);
        }
        echo "Updated $resource\n";
    }
}
