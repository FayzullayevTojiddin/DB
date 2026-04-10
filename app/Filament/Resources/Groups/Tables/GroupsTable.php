<?php

namespace App\Filament\Resources\Groups\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['fakultet', 'direction', 'kurator.user']))
            ->columns([
                TextColumn::make('fakultet.title')
                    ->label('Fakultet')
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('direction.title')
                    ->label("Yo'nalish")
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('kurator.user.name')
                    ->label('Kurator')
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('title')
                    ->label('Nomi')
                    ->searchable()
                    ->alignCenter(),
                IconColumn::make('is_active')
                    ->label('Holati')
                    ->boolean()
                    ->alignCenter(),
                TextColumn::make('created_at')
                    ->label('Yaratilgan')
                    ->dateTime()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Yangilangan')
                    ->dateTime()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('toggle_active')
                    ->label(fn ($record) => $record->is_active ? 'Nofaollashtirish' : 'Faollashtirish')
                    ->icon(fn ($record) => $record->is_active ? Heroicon::OutlinedXCircle : Heroicon::OutlinedCheckCircle)
                    ->color(fn ($record) => $record->is_active ? 'danger' : 'success')
                    ->iconButton()
                    ->action(fn ($record) => $record->update(['is_active' => !$record->is_active])),
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
