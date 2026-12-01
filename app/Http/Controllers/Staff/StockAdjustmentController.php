<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockAdjustmentController extends Controller
{
    public function edit(Book $book)
    {
        $adjustments = $book->stockAdjustments()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('staff.books.stock', compact(
            'book',
            'adjustments'
        ));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:addition,subtraction'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'type.required' => 'Pilih jenis penyesuaian stok.',
            'type.in' => 'Jenis penyesuaian tidak valid.',
            'quantity.required' => 'Jumlah stok wajib diisi.',
            'quantity.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah stok minimal 1.',
            'quantity.max' => 'Jumlah stok maksimal 1.000.000.',
            'reason.required' => 'Alasan penyesuaian wajib diisi.',
            'reason.max' => 'Alasan maksimal 500 karakter.',
        ]);

        DB::transaction(function () use ($book, $validated) {
            $lockedBook = Book::query()
                ->whereKey($book->id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = (int) $lockedBook->stock;
            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'subtraction') {
                if ($quantity > $before) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi. Stok tersedia saat ini hanya ' . $before . ' buku.',
                    ]);
                }

                $after = $before - $quantity;
            } else {
                $after = $before + $quantity;
            }

            if ($after > 4294967295) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah stok melebihi batas maksimum sistem.',
                ]);
            }

            $lockedBook->stock = $after;
            $lockedBook->save();

            StockAdjustment::create([
                'book_id' => $lockedBook->id,
                'user_id' => Auth::id(),
                'type' => $validated['type'],
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'reason' => $validated['reason'],
            ]);
        });

        return redirect()
            ->route('staff.books.stock.edit', $book->id)
            ->with('success', 'Penyesuaian stok berhasil disimpan.');
    }
}
