<?php
namespace App\Http\Controllers\Frontend\Staff;
use App\Http\Controllers\Controller;
use App\Models\ICTCourse;
use App\Models\ICTInvoice;
use App\Models\ICTInvoiceItems;
use App\Models\ICTPayments;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
class IctInvoicePaymentController extends Controller
{
    public function studentInvoice(Request $request, ICTCourse $course, User $student): View
    {
        $course->loadMissing(['instructor', 'schedule']);
        // Matched via the invoice's line items, not the invoice header's
        // own course_id — a multi-course invoice only has ONE header
        // course (the "primary" one at checkout), so looking up by header
        // course_id alone makes every other course on that same invoice
        // come back "no invoice found" even though the student paid for
        // it in the very same transaction.
        $invoice = ICTInvoice::with(['staff', 'paidBy', 'items.course'])
            ->where('student_id', $student->id)
            ->whereHas('items', fn($q) => $q->where('course_id', $course->id))
            ->latest()
            ->first();
        abort_if(!$invoice, 404, 'Invoice not found for this student and course.');
        $invoiceItems = ICTInvoiceItems::with('course')->where('invoice_id', $invoice->id)->get();
        $payments = ICTPayments::with('paidBy')->where('invoice_id', $invoice->id)->orderBy('paid_at')->get();
        return view('frontend.staff.pages.invoice-payment-detail.student-invoice', [
            'page_title' => 'ICT | STAFF | STUDENT INVOICE',
            'course' => $course,
            'student' => $student,
            'invoice' => $invoice,
            'invoiceItems' => $invoiceItems,
            'payments' => $payments,
        ]);
    }
}
