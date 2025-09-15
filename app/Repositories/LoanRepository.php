<?php

namespace App\Repositories;

use App\Models\Loan;

class LoanRepository implements LoanRepositoryInterface
{
    public function getAll()
    {
        return Loan::all();
    }
    public function find(int $id)
    {
        return Loan::find($id);
    }
    public function create(mixed $data)
    {
        return Loan::create($data);
    }
    public function update(mixed $data, $id)
    {
        $loan = Loan::find($id);
        return $loan->update($data);
    }
    public function delete(int $id)
    {
        return Loan::destroy($id);
    }
}
