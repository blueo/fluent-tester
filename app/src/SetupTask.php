<?php

namespace App;

use SilverStripe\Assets\Folder;
use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use TractorCow\Fluent\Model\Locale;
use TractorCow\Fluent\State\FluentState;

class SetupTask extends BuildTask
{
     protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $en = Locale::create([
            'Title'           => 'en',
            'Locale'          => 'en_nz',
            'URLSegment'      => '/',
            'IsGlobalDefault' => true,
        ]);
        $en->write();

        $mi = Locale::create([
            'Title'           => 'mi',
            'Locale'          => 'mi_nz',
            'URLSegment'      => 'mi',
            'IsGlobalDefault' => false,
        ]);
        $mi->write();

        Locale::flush_and_destroy_cache();

        FluentState::singleton()->withState(function (FluentState $state): void {
            $state->setLocale('en_nz');
            $documents = Folder::create();
            $documents->Name = 'Uploads';
            $documents->ShowInSearch = 0;
            $documents->write();

            $documents = Folder::create();
            $documents->Name = 'Documents';
            $documents->ShowInSearch = 0;
            $documents->write();
        });

        return Command::SUCCESS;
    }
}
