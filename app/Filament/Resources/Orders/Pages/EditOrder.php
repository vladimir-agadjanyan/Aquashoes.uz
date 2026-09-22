<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\Order\OrderService;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Order $record */
        $order = $record;

        $newStatus = OrderStatus::from($data['status']);

        if ($order->status !== $newStatus) {
            app(OrderService::class)->updateStatus(
                $order,
                $newStatus,
            );
        }

        unset($data['status']);

        $order->update($data);

        return $order->refresh();
    }

    public function content(Schema $schema): Schema
    {
        if ($this->hasCombinedRelationManagerTabsWithContent()) {
            return $schema
                ->components([
                    $this->getRelationManagersContentComponent(),
                ]);
        }

        return $schema
            ->components([
                $this->getRelationManagersContentComponent(),
                $this->getFormContentComponent(),
            ]);
    }

    protected function getRedirectUrl(): string
    {
        return OrderResource::getUrl('index');
    }
}
