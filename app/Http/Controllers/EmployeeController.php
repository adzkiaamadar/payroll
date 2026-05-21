<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index() {
        $employees = Employee::all(); // mengambil data karyawan melalui model
        return view('employee.index', compact('employees')); // mengirim data karyawan keview
    }

    public function create() {
        return view('employee.create');
    }

    public function store(EmployeeRequest $request) {
        // dd($request->all());    
        Employee::create($request->validated());
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function edit($id) {
        //$employees = Employee::all();
        $employee = Employee::findOrFail($id);
        return view('employee.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, $id,) {
        $employee = Employee::findOrFail($id); // mencari data karyawan yang baru
        $employee->update($request->validated());
        return redirect()->route('karyawan.index')->with('success', 'Data berhasil di update');
    }

    public function destroy($id) {
        $employee = Employee::findOrFail($id); // mencari data yang mau dihapus
        $employee->delete();
        return redirect()->route('karyawan.index')->with('success', 'Data berhasil di hapus');
    }
}