<?php

namespace App\Http\Controllers;

use App\Http\Requests\SalaryRequest;
use App\Models\Employee;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index() {
        $salaries = Salary::all();
        return view('salary.index', compact('salaries')); // mengirim data karyawan keview
    }

    public function create($employeeId) {
        $employee = Employee::findOrFail($employeeId);
        return view('salary.create', compact('employee'));
    }

    public function store(SalaryRequest $request) {
        Salary::create([
            'employee_id'              => $request->employee_id,
            'gaji_pokok'               => $request->gaji_pokok,
            'tunjangan_makan'          => $request->tunjangan_makan,
            'tunjangan_transportasi'   => $request->tunjangan_transportasi,
            'potongan'                 => $request->potongan,
            'gaji_bersih'              => $request->gaji_bersih,
            'bulan'                    => $request->bulan,
            'tahun'                    => $request->tahun
        ]);

        return redirect()->route('gaji.index')->with ('sucess', 'Derhasil menambahkan data gaji karyawan'); //
    }

    public function show($id) {
        $salary = Salary::findOrFail ($id);
        return view('salary.show', compact('salary'));
    }

    public function download($id) {
        // dapatkan data yang ingin di buat pdf
        $salary = Salary::with('employee')->findOrFail ($id);
        // return view('salary.pdf', compact('salary'));
        // membuat pdt
        $pdf = Pdf::loadView('salary.pdf', compact('salary'))->setPaper('a4', 'potrait');
        // setting nama pdf yang di download
        $filename = 'slip-gaji-' . $salary->employee->name . '-' . $salary->bulan . '-' . $salary->tahun . '.pdf';
        return $pdf->download($filename);
    }

    public function destroy($id) {
        $salary = Salary::findOrFail($id); // mencari data yang mau dihapus
        $salary->delete();
        return redirect()->route('gaji.index')->with('success', 'Data berhasil di hapus');
    }

}
