<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VisitLogResource\Pages;
use App\Models\VisitLog;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VisitLogResource extends Resource
{
    protected static ?string $model = VisitLog::class;
    protected static ?string $navigationIcon  = 'heroicon-o-eye';
    protected static ?string $navigationLabel = '访问记录';
    protected static ?string $navigationGroup = '数据统计';
    protected static ?string $modelLabel      = '访问记录';
    protected static ?string $pluralModelLabel = '访问记录';
    protected static ?int    $navigationSort  = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('visited_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('visited_at')
                    ->label('访问时间')
                    ->dateTime('m-d H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('ip')
                    ->label('IP')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('location')
                    ->label('位置')
                    ->getStateUsing(fn ($record) => implode(' ', array_filter([
                        $record->country, $record->region, $record->city
                    ])) ?: '-')
                    ->icon('heroicon-o-map-pin'),
                Tables\Columns\TextColumn::make('isp')
                    ->label('运营商')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('path')
                    ->label('访问页面')
                    ->limit(40)
                    ->searchable()
                    ->tooltip(fn ($record) => $record->path),
                Tables\Columns\TextColumn::make('device')
                    ->label('设备')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'Mobile'  => 'warning',
                        'Tablet'  => 'info',
                        'Bot'     => 'danger',
                        default   => 'success',
                    }),
                Tables\Columns\TextColumn::make('browser')
                    ->label('浏览器')
                    ->limit(15),
                Tables\Columns\TextColumn::make('os')
                    ->label('系统')
                    ->limit(15)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('referer')
                    ->label('来源')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->tooltip(fn ($record) => $record->referer),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('device')
                    ->label('设备类型')
                    ->options([
                        'Desktop' => '电脑',
                        'Mobile'  => '手机',
                        'Tablet'  => '平板',
                        'Bot'     => '爬虫',
                    ]),
                Tables\Filters\Filter::make('visited_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from')->label('开始日期'),
                        \Filament\Forms\Components\DatePicker::make('until')->label('结束日期'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q, $d) => $q->whereDate('visited_at', '>=', $d))
                            ->when($data['until'], fn ($q, $d) => $q->whereDate('visited_at', '<=', $d));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) $indicators[] = '从 ' . $data['from'];
                        if ($data['until'] ?? null) $indicators[] = '至 ' . $data['until'];
                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('批量删除'),
                ]),
            ])
            ->poll('30s');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVisitLogs::route('/'),
        ];
    }
}
