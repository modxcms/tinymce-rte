<?php

if ($object->xpdo) {
    /** @var modX $modx */
    $modx =& $object->xpdo;

    switch ($options[xPDOTransport::PACKAGE_ACTION]) {
        case xPDOTransport::ACTION_INSTALL:
        case xPDOTransport::ACTION_UPGRADE:
            $coreFolder = $modx->getOption('tinymce.core_path', null, $modx->getOption('core_path') . 'components/tinymce/');
            $assetsFolder = $modx->getOption('tinymce.assets_path', null, $modx->getOption('assets_path') . 'components/tinymce/');
            if (file_exists($coreFolder)) {
                $coreFolder = new RecursiveDirectoryIterator($coreFolder, FilesystemIterator::SKIP_DOTS);
                $coreFolder = new RecursiveIteratorIterator($coreFolder, RecursiveIteratorIterator::CHILD_FIRST);
                foreach ($coreFolder as $file) {
                    if ($file->isDir()) {
                        rmdir($file->getRealPath());
                    } else {
                        unlink($file->getRealPath());
                    }
                }
            }
            if (file_exists($assetsFolder)) {
                $assetsFolder = new RecursiveDirectoryIterator($assetsFolder, FilesystemIterator::SKIP_DOTS);
                $assetsFolder = new RecursiveIteratorIterator($assetsFolder, RecursiveIteratorIterator::CHILD_FIRST);
                foreach ($assetsFolder as $file) {
                    if ($file->isDir()) {
                        rmdir($file->getRealPath());
                    } else {
                        unlink($file->getRealPath());
                    }
                }
            }
            break;
    }
}