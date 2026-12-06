<?php

namespace RameezScripts\Installer\Events;

use Symfony\Component\Console\Output\ConsoleOutput;

class ComposerEvents
{
    /**
     * Post create project.
     *
     * @return void
     */
    public static function postCreateProject()
    {
        $output = new ConsoleOutput;

        $output->writeln(file_get_contents(__DIR__.'/../Templates/on-boarding.php'));

        $output->writeln(self::cloudHostingBox());
    }

    /**
     * Build the help box shown after install.
     *
     * @return string
     */
    public static function cloudHostingBox()
    {
        $width = 64;

        $background = '#1d4ed8';

        $lines = [
            ['★ RS CRM IS READY', 'fg=#facc15;options=bold'],
            ['', 'fg=#ffffff'],
            ['Need setup, hosting or a custom feature?', 'fg=#ffffff'],
            ['', 'fg=#ffffff'],
            ['WhatsApp: https://wa.me/923435347417', 'fg=#bae6fd;options=bold'],
            ['Email:    Contact@rameezscripts.com', 'fg=#bae6fd;options=bold'],
        ];

        $blankRow = "<bg={$background}>".str_repeat(' ', $width).'</>';

        $rows = [PHP_EOL, $blankRow];

        foreach ($lines as [$text, $style]) {
            $content = '  '.$text;

            $content .= str_repeat(' ', max(0, $width - mb_strlen($content)));

            $rows[] = "<bg={$background};{$style}>{$content}</>";
        }

        $rows[] = $blankRow;

        return implode(PHP_EOL, $rows).PHP_EOL;
    }
}
