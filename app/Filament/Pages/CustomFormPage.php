<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use BackedEnum;
use Filament\Actions\Action as ActionsAction;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction as ActionsDeleteAction;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Actions\DeleteAction;
use Barryvdh\DomPDF\Facade\Pdf;
class CustomFormPage extends Page implements Forms\Contracts\HasForms, Tables\Contracts\HasTable
{
    use Forms\Concerns\InteractsWithForms;
    use Tables\Concerns\InteractsWithTable;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-credit-card';
    protected static \UnitEnum|string|null $navigationGroup = 'POS Management';
    protected static ?string $navigationLabel = 'CustomFormpage';
    protected string $view = 'filament.pages.custom-form-page';

    public $cart = [];

    public $category_id = null;
    public $product_id = null;
    public $quantity = null;
    public $customer_id = null;

    public $stock = null;
    public $price = null;
    public $subtotal = null;
    public function addProduct()
    {
        $product = Product::find($this->product_id);
        $customer = Customer::find($this->customer_id);
        $category = Category::find($this->category_id);

        if (! $product || ! $customer || ! $category) {
            session()->flash('error', 'Invalid selection. Please check inputs.');
            return;
        }

        $quantity = $this->quantity;
        $price = $product->price;
        $total = $quantity * $price;

        if ($quantity > $this->stock) {
            session()->flash('error', 'Requested quantity exceeds available stock.');
            return;
        }

        $this->cart[] = [
            'id' => $product->id,
            'customer_id' => $customer->id,
            'category_name' => $category->name,
            'product_name' => $product->name,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $total,
        ];

        $this->stock -= $quantity;
        $this->reset(['product_id', 'quantity', 'subtotal']); // reset fields after adding
    }

    public function removeProduct($id)
    {
        $this->cart = collect($this->cart)
            ->where('id', '!=', $id)
            ->values()
            ->toArray();
    }

    public function updatedProductId($value)
    {
        $product = Product::find($value);
        if ($product) {
            $this->stock = $product->stock;
            $this->price = $product->price;
            $this->subtotal = $this->quantity ? $this->quantity * $product->price : null;
        } else {
            $this->reset(['stock', 'price', 'subtotal']);
        }
    }

    public function updatedQuantity($value)
    {
        $this->subtotal = ($this->price && $value) ? $this->price * $value : null;
    }

    public function getFormSchema(): array
    {
        return [
            Select::make('category_id')
                ->label('Category')
                ->options(Category::pluck('name', 'id')->toArray())
                ->reactive()
                ->live()
                ->afterStateUpdated(fn($set) => $set('product_id', null)),

            Select::make('product_id')
                ->label('Product')
                ->options(fn($get) => $get('category_id')
                    ? Product::where('category_id', $get('category_id'))->pluck('name', 'id')->toArray()
                    : [])
                ->reactive()
                ->live()
                ->searchable()
                ->disabled(fn($get) => ! $get('category_id')),

            TextInput::make('stock')
                ->numeric()
                ->dehydrated(false)
                ->reactive(),

            TextInput::make('price')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->reactive(),

            TextInput::make('quantity')
                ->numeric()
                ->required()
                ->reactive()
                ->live(),

            TextInput::make('subtotal')
                ->numeric()
                ->disabled()
                ->dehydrated(false)
                ->reactive(),

            Select::make('customer_id')
                ->label('Customer')
                ->options(Customer::pluck('name', 'id')->toArray())
                ->required(),
        ];
    }

    public function storeCart()
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Cart is empty. Please add products first.');
            return;
        }

        $total = collect($this->cart)->sum('total');
        $sales = Sale::create([
            'customer_id' => $this->customer_id,
            'total' => $total,
        ]);

        foreach ($this->cart as $item) {
            SaleItem::create([
                'sale_id' => $sales->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total'],
            ]);

            Product::find($item['id'])?->decrement('stock', $item['quantity']);
        }

        $this->cart = [];
        session()->flash('success', 'Sale saved successfully with items!');

        $sales->load(['customer', 'items.product']);

        // $sale = Sale::find(1);

        //    return view('pdf.invoice')->with('sales', $sales);
        return redirect()->route('pdf.invoice', $sales);
    }


    public function printCart()
    {
        return $this->cart;
    }

    /** Show Add Product button under the form */
    public function getFormActions(): array
    {
        return [
            Action::make('addProduct')
                ->label('Add Product')
                ->action('addProduct')
                ->color('success'),
        ];
    }

    /** Show Save Sale button and row Remove button in the table */
    public function table(Table $table): Table
    {
        return $table
            ->heading('🛒 Selected Products')
            ->records(fn() => collect($this->cart)->map(fn($item) => (array) $item)) // normalize
            ->columns([
                TextColumn::make('customer_id')->label('Customer ID')->sortable()->searchable(),
                TextColumn::make('category_name')->label('Category'),
                TextColumn::make('product_name')->label('Product'),
                TextColumn::make('quantity')->label('Qty'),
                TextColumn::make('price')->label('Price'),
                TextColumn::make('total')->label('Total')->color('success')->weight('bold'),
            ])
            ->actions([
                Action::make('remove')
                    ->label('🗑️ Remove')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn($record) => $this->removeProduct($record['id'] ?? null)), // safe array access
            ]);
    }
    public function deleteSelected()
    {
        $this->cart = [];
        session()->flash('success', 'All items removed from the cart.');
    }
}
