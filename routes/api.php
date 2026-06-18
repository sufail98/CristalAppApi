<?php

use App\Http\Controllers\AccountGroupController;
use App\Http\Controllers\AccountLedgerController;
use App\Http\Controllers\MobileAppController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\NationalityController;
use App\Http\Controllers\ReligionController;

use App\Http\Controllers\ReligionCategoryController;
use App\Http\Controllers\CasteController;
use App\Http\Controllers\StandardController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\MadrassaStandardController;
use App\Http\Controllers\MadrassaDivisionController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\AccYearController;
use App\Http\Controllers\StudentAdmissionController;
use App\Http\Controllers\BusRegisterController;
use App\Http\Controllers\CurrentStatusController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\VehicleRegisterController;
use App\Http\Controllers\StudentAttendanceMasterController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\ContraMasetrController;
use App\Http\Controllers\FeePaymentMasterController;
use App\Http\Controllers\FeeMonthController;
use App\Http\Controllers\FeeSettingController;
use App\Http\Controllers\FeeSettingStudentController;
use App\Http\Controllers\FeePaymentCancelController;
use App\Http\Controllers\JournalMasetrController;
use App\Http\Controllers\PayableMasterController;
use App\Http\Controllers\PaymentMasterController;

use App\Http\Controllers\ReceiptMasterController;
use App\Http\Controllers\ReceivableMasterController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\UserPrivilegeController;
use App\Http\Controllers\ExamMarkEntryController;
use App\Http\Controllers\ExamTermController;
use App\Http\Controllers\ExamTypeController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\VanSaleRegisterController;
use App\Http\Controllers\TimeTableMasterController;
use App\Http\Controllers\ClassDiaryController;
use App\Http\Controllers\EmployeeCategoryController;
use App\Http\Controllers\FeedMasterController;
use App\Http\Controllers\ExamGradeSettingsController;
use App\Http\Controllers\ExamGradePlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SuffixPrefixController;
use App\Http\Controllers\FinancialYearController;
use App\Http\Controllers\ConsessionController;
use App\Http\Controllers\ClassChargeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\VisitorsRegisterController;
use App\Http\Controllers\ComplaintRegisterController;
use App\Http\Controllers\CallLogsController;
use App\Http\Controllers\CouriersRegisterController;
use App\Http\Controllers\AppointmentsRegisterController;
use App\Http\Controllers\DialylogsController;
use App\Http\Controllers\AdmissionEnquiryController;
use App\Http\Controllers\StudentMedicareController;
use App\Http\Controllers\StudentPermissionController;
use App\Http\Controllers\StudentCertificateRecordController;
use App\Http\Controllers\StudentFeeRemainderController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CurrencyConversionController;
use App\Http\Controllers\GeneralReminderController;
use App\Http\Controllers\ExamScholasticTermsController;
use App\Http\Controllers\ExamScholasticActivitiesController;
use App\Http\Controllers\ExamScholasticGradeEntryController;
use App\Http\Controllers\BoardingPointController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\TransferCertificateController;
use App\Http\Controllers\PayheadController;
use App\Http\Controllers\SalarySettingsController;
use App\Http\Controllers\SalaryAdvancePaymentController;
use App\Http\Controllers\BonusDeductionMasterController;
use App\Http\Controllers\StaffAttendanceMasterController;
use App\Http\Controllers\TaxMasterController;
use App\Http\Controllers\ConductCertificateController;
use App\Http\Controllers\StudentsAbstractController;
use App\Http\Controllers\SchoolCertificateController;
use App\Http\Controllers\AadharEnrollmentCertificateController;
use App\Http\Controllers\StudentHolidayRegisterController;
use App\Http\Controllers\StaffHolidayRegisterController;
use App\Http\Controllers\SalaryMasterController;
use App\Http\Controllers\LibraryCategoryController;
use App\Http\Controllers\LibraryBooksController;
use App\Http\Controllers\LibraryAuthorController;
use App\Http\Controllers\LibraryPublisherController;
use App\Http\Controllers\LibraryBookIssueStudentsController;
use App\Http\Controllers\LibraryBookReturnStudentsController;
use App\Http\Controllers\LibraryBookIssueStaffController;
use App\Http\Controllers\LibraryBookReturnStaffController;
use App\Http\Controllers\CalendarCategoryController;
use App\Http\Controllers\SchoolCalendarController;













Route::post('/get-school', [SchoolController::class, 'GetSchool']);
Route::post('school/store', [SchoolController::class, 'store']);
Route::post('school/update/{id}', [SchoolController::class, 'update']);

Route::get('/check-auth', [UserController::class, 'checkAuth']);
Route::post('/student-login',  [StudentAdmissionController::class, 'studentLogin']);
Route::post('/check-registration-status', [VanSaleRegisterController::class, 'checkRegistration']);


Route::middleware(['database.switcher'])->group(function () {
    Route::post('/login', [UserController::class, 'login']);
    // For Mobile App
    Route::prefix('app')->group(function () {
        Route::get('/branch-byid/{id}', [BranchController::class, 'show']);
        Route::post('/student-login',  [MobileAppController::class, 'studentLogin']);
        Route::post('/check-registration-status', [MobileAppController::class, 'checkRegistration']);
    });
});



Route::middleware(['database.switcher', 'auth:sanctum'])->group(function () {
    // user
    Route::post('/logout', [UserController::class, 'logout']);
    // Route::post('/save-user', [UserController::class, 'store']);
    // Route::get('/user-byid/{id}', [UserController::class, 'show']);
    // Route::get('/users', [UserController::class, 'index']);
    // Route::post('/update-user/{id}', [UserController::class, 'update']);
    // Route::get('/delete-user/{id}', [UserController::class, 'destroy']);


    // For Mobile App
    Route::prefix('app')->group(function () {
        Route::post('/gettimetableby-accyear', [MobileAppController::class, 'getTimeTableByFilters']);
        Route::post('/get-classdiary-byadmno', [MobileAppController::class, 'getAdmissionClassDiary']);
        Route::post('/feePaidList', [MobileAppController::class, 'feePaidList']);
        Route::post('/getUnpaidfee-byadmno', [MobileAppController::class, 'getUnpaidFees']);
        Route::post('/feed-report', [MobileAppController::class, 'feedReport']);
        Route::get('/ExamTerms/{id}', [MobileAppController::class, 'index']);
        Route::post('/single-student-marklist-term-type', [MobileAppController::class, 'ExamMarkReportSingleStudent']);
        Route::post('/class-wise-material-get', [MobileAppController::class, 'getMaterialClasswise']);
        Route::post('/student-wise-attendance-report-bydate', [MobileAppController::class, 'StudentwiseAttendanceReportByDate']);
        Route::post('/student-wise-attendance-report-bymonth', [MobileAppController::class, 'StudentwiseAttendanceReportByMonth']);
        Route::post('/feed-action', [MobileAppController::class, 'setAction']);
        Route::get('/subjects/{id}', [SubjectController::class, 'index']);
        Route::post('/get-all-materials', [MobileAppController::class, 'getAllMaterial']);
    });

    Route::post('/save-user', [UserController::class, 'store']);
    Route::get('/user-byid/{id}', [UserController::class, 'show']);
    Route::post('/users', [UserController::class, 'index']);
    Route::post('/update-user/{id}', [UserController::class, 'update']);
    Route::get('/delete-user/{id}', [UserController::class, 'destroy']);

    Route::post('/user-groups', [UserGroupController::class, 'index']);
    Route::get('/active-user-groups', [UserGroupController::class, 'active']);
    Route::get('/get-user-group-byId/{id}', [UserGroupController::class, 'show']);
    Route::post('/save-user-group', [UserGroupController::class, 'store']);
    Route::post('/update-user-group/{id}', [UserGroupController::class, 'update']);
    Route::get('/delete-user-group/{id}', [UserGroupController::class, 'destroy']);
    Route::get('/toggle-user-group-status/{id}', [UserGroupController::class, 'toggleStatus']);


    //section
    Route::post('/save-section', [SectionController::class, 'store']);
    Route::get('/section-byid/{id}', [SectionController::class, 'show']);
    Route::post('/sections', [SectionController::class, 'index']);
    Route::post('/update-section/{id}', [SectionController::class, 'update']);
    Route::get('/delete-section/{id}', [SectionController::class, 'destroy']);

    //place
    Route::post('/save-place', [PlaceController::class, 'store']);
    Route::get('/place-byid/{id}', [PlaceController::class, 'show']);
    Route::post('/places', [PlaceController::class, 'index']);
    Route::post('/update-place/{id}', [PlaceController::class, 'update']);
    Route::get('/delete-place/{id}', [PlaceController::class, 'destroy']);

    //post
    Route::post('/save-post', [PostController::class, 'store']);
    Route::get('/post-byid/{id}', [PostController::class, 'show']);
    Route::post('/posts', [PostController::class, 'index']);
    Route::post('/update-post/{id}', [PostController::class, 'update']);
    Route::get('/delete-post/{id}', [PostController::class, 'destroy']);


    //district
    Route::post('/save-district', [DistrictController::class, 'store']);
    Route::get('/district-byid/{id}', [DistrictController::class, 'show']);
    Route::post('/Districts', [DistrictController::class, 'index']);
    Route::post('/update-district/{id}', [DistrictController::class, 'update']);
    Route::get('/delete-district/{id}', [DistrictController::class, 'destroy']);

    //state
    Route::post('/save-state', [StateController::class, 'store']);
    Route::get('/state-byid/{id}', [StateController::class, 'show']);
    Route::post('/states', [StateController::class, 'index']);
    Route::post('/update-state/{id}', [StateController::class, 'update']);
    Route::get('/delete-state/{id}', [StateController::class, 'destroy']);

    //nationality
    Route::post('/save-nationality', [NationalityController::class, 'store']);
    Route::get('/nationality-byid/{id}', [NationalityController::class, 'show']);
    Route::post('/nationalities', [NationalityController::class, 'index']);
    Route::post('/update-nationality/{id}', [NationalityController::class, 'update']);
    Route::get('/delete-nationality/{id}', [NationalityController::class, 'destroy']);

    //religion
    Route::post('/save-religion', [ReligionController::class, 'store']);
    Route::get('/religion-byid/{id}', [ReligionController::class, 'show']);
    Route::post('/religions', [ReligionController::class, 'index']);
    Route::post('/update-religion/{id}', [ReligionController::class, 'update']);
    Route::get('/delete-religion/{id}', [ReligionController::class, 'destroy']);


    //religion category
    Route::post('/save-religioncategory', [ReligionCategoryController::class, 'store']);
    Route::get('/religioncategory-byid/{id}', [ReligionCategoryController::class, 'show']);
    Route::post('/religioncategories', [ReligionCategoryController::class, 'index']);
    Route::post('/update-religioncategory/{id}', [ReligionCategoryController::class, 'update']);
    Route::get('/delete-religioncategory/{id}', [ReligionCategoryController::class, 'destroy']);



    //caste
    Route::post('/save-caste', [CasteController::class, 'store']);
    Route::get('/caste-byid/{id}', [CasteController::class, 'show']);
    Route::post('/castes', [CasteController::class, 'index']);
    Route::post('/update-caste/{id}', [CasteController::class, 'update']);
    Route::get('/delete-caste/{id}', [CasteController::class, 'destroy']);


    //standard
    Route::post('/save-standard', [StandardController::class, 'store']);
    Route::get('/standard-byid/{id}', [StandardController::class, 'show']);
    Route::post('/standards', [StandardController::class, 'index']);
    Route::post('/update-standard/{id}', [StandardController::class, 'update']);
    Route::get('/delete-standard/{id}', [StandardController::class, 'destroy']);


    //division
    Route::post('/save-Division', [DivisionController::class, 'store']);
    Route::get('/division-byid/{id}', [DivisionController::class, 'show']);
    Route::post('/divisions', [DivisionController::class, 'index']);
    Route::post('/update-division/{id}', [DivisionController::class, 'update']);
    Route::get('/delete-division/{id}', [DivisionController::class, 'destroy']);


    //madrassasatndard
    Route::post('/save-madrassastandard', [MadrassaStandardController::class, 'store']);
    Route::get('/madrassastandard-byid/{id}', [MadrassaStandardController::class, 'show']);
    Route::post('/madrassastandards', [MadrassaStandardController::class, 'index']);
    Route::post('/update-madrassastandard/{id}', [MadrassaStandardController::class, 'update']);
    Route::get('/delete-madrassastandard/{id}', [MadrassaStandardController::class, 'destroy']);



    //madrassadivision
    Route::post('/save-madrassadivision', [MadrassaDivisionController::class, 'store']);
    Route::post('/madrassadivisions', [MadrassaDivisionController::class, 'index']);
    Route::get('/madrassadivision-byid/{id}', [MadrassaDivisionController::class, 'show']);
    Route::post('/update-madrassadivision/{id}', [MadrassaDivisionController::class, 'update']);
    Route::get('/delete-madrassadivision/{id}', [MadrassaDivisionController::class, 'destroy']);


    //language
    Route::post('/save-language', [LanguageController::class, 'store']);
    Route::get('/language-byimadrassadivisionsd/{id}', [LanguageController::class, 'show']);
    Route::post('/languages', [LanguageController::class, 'index']);
    Route::post('/update-language/{id}', [LanguageController::class, 'update']);
    Route::get('/delete-language/{id}', [LanguageController::class, 'destroy']);


    //accyear
    Route::post('/save-accyear', [AccYearController::class, 'store']);
    Route::get('/accyear-byid/{id}', [AccYearController::class, 'show']);
    Route::post('/accyears', [AccYearController::class, 'index']);
    Route::post('/update-accyear/{id}', [AccYearController::class, 'update']);
    Route::get('/accyear-language/{id}', [AccYearController::class, 'destroy']);


    //studentadmission

    Route::post('/save-studentadmission', [StudentAdmissionController::class, 'store']);
    Route::post('/save-student-login', [StudentAdmissionController::class, 'StoreStudentLogin']);
    Route::post('/student-login-app-status', [StudentAdmissionController::class, 'updateAppStatus']);

    Route::get('/studentadmission-byid/{id}', [StudentAdmissionController::class, 'show']);
    Route::post('/studentadmissions', [StudentAdmissionController::class, 'index']);
    Route::post('/admission-report', [StudentAdmissionController::class, 'admissionReport']);
    Route::post('/update-studentadmission/{id}', [StudentAdmissionController::class, 'update']);
    Route::get('/delete-studentadmission/{id}', [StudentAdmissionController::class, 'destroy']);
    Route::post('/student-list-from-current-status', [StudentAdmissionController::class, 'StudentListFromCurrentStatus']);
    Route::get('/admission/next-scode/{sectionId}', [StudentAdmissionController::class, 'getNextScode']);
    Route::post('/admission/student-count', [StudentAdmissionController::class, 'getStudentCount']);
    Route::get('/total-admission-summary/{accYear}', [StudentAdmissionController::class, 'getAdmissionSummary']);
    Route::post('/current-student-summary', [StudentAdmissionController::class, 'getCurrentStudentSummary']);
    Route::get('/section-wise-students/{accYear}', [StudentAdmissionController::class, 'getSectionWiseStudentSummary']);
    Route::post('/admission-dashboard', [StudentAdmissionController::class, 'getAdmissionDashboard']);
    Route::post('/consessiontypereport', [StudentAdmissionController::class, 'ConsessionTypeReport']);
    Route::post('/feepaymentdailycollectionreport', [StudentAdmissionController::class, 'feePaymentDailyCollectionReport']);






    //busregister
    Route::post('/save-busregister', [BusRegisterController::class, 'store']);
    Route::get('/busregister-byid/{id}', [BusRegisterController::class, 'show']);
    Route::post('/busregister', [BusRegisterController::class, 'index']);
    Route::post('/update-busregister/{id}', [BusRegisterController::class, 'update']);
    Route::get('/delete-busregister/{id}', [BusRegisterController::class, 'destroy']);
    Route::post('/bus-register-report', [BusRegisterController::class, 'busRegisterReport']);


    //currentstatus
    Route::post('/save-currentstatus', [CurrentStatusController::class, 'store']);
    Route::get('/currentstatus-byid/{id}', [CurrentStatusController::class, 'show']);
    Route::post('/currentstatus', [CurrentStatusController::class, 'index']);
    Route::post('/update-currentstatus/{id}', [CurrentStatusController::class, 'update']);
    Route::get('/delete-currentstatus/{id}', [CurrentStatusController::class, 'destroy']);
    Route::post('/update-current-status-by-admNo', [CurrentStatusController::class, 'updateCurrentStatus']);
    Route::post('/update-current-status-updatestatus', [CurrentStatusController::class, 'UpdateCurrentStatusUpdateStatus']);




    //vehicletype
    Route::post('/save-vehicletype', [VehicleTypeController::class, 'store']);
    Route::post('/vehicletypes', [VehicleTypeController::class, 'index']);
    Route::get('/vehicletype-byid/{id}', [VehicleTypeController::class, 'show']);
    Route::post('/update-vehicletype/{id}', [VehicleTypeController::class, 'update']);
    Route::get('/delete-vehicletype/{id}', [VehicleTypeController::class, 'destroy']);


    //vehicle register
    Route::post('/save-vehicleregister', [VehicleRegisterController::class, 'store']);
    Route::post('/vehicleregisters', [VehicleRegisterController::class, 'index']);
    Route::get('/vehicleregister-byid/{id}', [VehicleRegisterController::class, 'show']);
    Route::post('/update-vehicleregister/{id}', [VehicleRegisterController::class, 'update']);
    Route::get('/delete-vehicleregister/{id}', [VehicleRegisterController::class, 'destroy']);
    Route::post('/get-vehicle-number', [VehicleRegisterController::class, 'getVehicleNumber']);



    //studentattendencemaster


    Route::post('/save-StudentAttendanceMaster', [StudentAttendanceMasterController::class, 'store']);
    Route::post('/StudentAttendanceMaster', [StudentAttendanceMasterController::class, 'index']);
    Route::get('/StudentAttendanceMaster-byid/{id}', [StudentAttendanceMasterController::class, 'show']);
    Route::post('/update-StudentAttendanceMaster/{id}', [StudentAttendanceMasterController::class, 'update']);
    Route::get('/delete-StudentAttendanceMaster/{id}', [StudentAttendanceMasterController::class, 'destroy']);


    //Exam Grade Plan
    Route::post('/exam-grade-plans', [ExamGradePlanController::class, 'index']);
    Route::get('/exam-grade-plan-byid/{id}', [ExamGradePlanController::class, 'show']);
    Route::post('/save-exam-grade-plan', [ExamGradePlanController::class, 'store']);
    Route::post('/update-exam-grade-plan/{id}', [ExamGradePlanController::class, 'update']);
    Route::get('/delete-exam-grade-plan/{id}', [ExamGradePlanController::class, 'destroy']);
    Route::get('/exam-grade-plans-data/{branchId}', [ExamGradePlanController::class, 'getPlans']);
    //ExamTerm
    Route::post('/save-ExamTerm', [ExamTermController::class, 'store']);
    Route::post('/ExamTerms', [ExamTermController::class, 'index']);
    Route::get('/ExamTerm-byid/{id}', [ExamTermController::class, 'show']);
    Route::post('/update-ExamTerm/{id}', [ExamTermController::class, 'update']);
    Route::get('/delete-ExamTerm/{id}', [ExamTermController::class, 'destroy']);


    //ExamType
    Route::post('/save-ExamType', [ExamTypeController::class, 'store']);
    Route::post('/ExamTypes', [ExamTypeController::class, 'index']);
    Route::get('/ExamType-byid/{id}', [ExamTypeController::class, 'show']);
    Route::post('/update-ExamType/{id}', [ExamTypeController::class, 'update']);
    Route::get('/delete-ExamType/{id}', [ExamTypeController::class, 'destroy']);

    //ExamGradeSettings
    Route::post('/save-ExamGradeSettings', [ExamGradeSettingsController::class, 'store']);
    Route::post('/ExamGradeSettings', [ExamGradeSettingsController::class, 'index']);
    Route::get('/ExamGradeSettings-byid/{id}', [ExamGradeSettingsController::class, 'show']);
    Route::post('/update-ExamGradeSettings/{id}', [ExamGradeSettingsController::class, 'update']);
    Route::get('/delete-ExamGradeSettings/{id}', [ExamGradeSettingsController::class, 'destroy']);



    Route::prefix('exam-mark-entry')->group(function () {
        Route::post('/store', [ExamMarkEntryController::class, 'store']);
        Route::post('/show-all', [ExamMarkEntryController::class, 'index']);
        Route::get('/show-by-id/{id}', [ExamMarkEntryController::class, 'show']);
        Route::post('/store', [ExamMarkEntryController::class, 'store']);
        Route::post('/update/{id}', [ExamMarkEntryController::class, 'update']);
        Route::post('/delete/{id}', [ExamMarkEntryController::class, 'destroy']);
    });
    Route::prefix('report')->group(function () {
        Route::post('individual-student', [ExamMarkEntryController::class, 'IndividualStudentReport']);
        Route::post('class-wise-list', [ExamMarkEntryController::class, 'ClassWiseListReport']);
        Route::post('type-wise-list', [ExamMarkEntryController::class, 'TypeWiseListReport']);
        Route::post('classwise-mark-list-with-term', [ExamMarkEntryController::class, 'classwiseMarkList']);
    });

    //subject
    Route::post('/save-subject', [SubjectController::class, 'store']);
    Route::post('/subjects', [SubjectController::class, 'index']);
    Route::get('/subject-byid/{id}', [SubjectController::class, 'show']);
    Route::post('/update-subject/{id}', [SubjectController::class, 'update']);
    Route::get('/delete-subject/{id}', [SubjectController::class, 'destroy']);


    //Route
    Route::post('/save-route', [RouteController::class, 'store']);
    Route::post('/routes', [RouteController::class, 'index']);
    Route::get('/route-byid/{id}', [RouteController::class, 'show']);
    Route::post('/update-route/{id}', [RouteController::class, 'update']);
    Route::get('/delete-route/{id}', [RouteController::class, 'destroy']);
    Route::post('/route-list', [RouteController::class, 'getRouteList']);



    //employee
    Route::post('/save-employee', [EmployeeController::class, 'store']);
    Route::get('/employee-byid/{id}', [EmployeeController::class, 'show']);
    Route::post('/employees', [EmployeeController::class, 'index']);
    Route::post('/update-employee/{id}', [EmployeeController::class, 'update']);
    Route::get('/delete-employee/{id}', [EmployeeController::class, 'destroy']);




    //branch
    Route::post('/save-branch', [BranchController::class, 'store']);
    Route::get('/branch-byid/{id}', [BranchController::class, 'show']);
    Route::post('/branches', [BranchController::class, 'index']);
    Route::post('/update-branch/{id}', [BranchController::class, 'update']);
    Route::get('/branch-delete/{id}', [BranchController::class, 'destroy']);




    //paymentmaster
    Route::post('/paymentmasters', [FeePaymentMasterController::class, 'index']);
    Route::get('/get-byid-paymentmaster/{id}', [FeePaymentMasterController::class, 'show']);
    Route::post('/save-paymentmaster', [FeePaymentMasterController::class, 'store']);
    Route::post('/update-paymentmaster/{id}', [FeePaymentMasterController::class, 'update']);
    Route::get('/paymentmaster-delete/{id}', [FeePaymentMasterController::class, 'destroy']);
    Route::get('/fees-dashboard/{accYear}', [FeePaymentMasterController::class, 'getFeePaymentDashboard']);
    Route::post('/feespotdiscountreport', [FeePaymentMasterController::class, 'FeespotDiscountReport']);






    //feemonth
    Route::post('/feemonths', [FeeMonthController::class, 'index']);
    Route::get('/get-byid-feemonth/{id}', [FeeMonthController::class, 'show']);
    Route::post('/save-feemonth', [FeeMonthController::class, 'store']);
    Route::post('/update-feemonth/{id}', [FeeMonthController::class, 'update']);
    Route::get('/feemonth-delete/{id}', [FeeMonthController::class, 'destroy']);
    Route::get('/feemonth-order-number', [FeeMonthController::class, 'getOrderNo']);



    //feesetting
    Route::post('/feesettings', [FeeSettingController::class, 'index']);
    Route::get('/get-byid-feesetting/{id}', [FeeSettingController::class, 'show']);
    Route::post('/save-feesetting', [FeeSettingController::class, 'store']);
    Route::post('/update-feesetting/{id}', [FeeSettingController::class, 'update']);
    Route::get('/feesetting-delete/{id}', [FeeSettingController::class, 'destroy']);



    //feesettingstudent
    Route::post('/feesettingstudents', [FeeSettingStudentController::class, 'index']);
    Route::get('/get-byid-feesettingstudent/{id}', [FeeSettingStudentController::class, 'show']);
    Route::post('/save-feesettingstudent', [FeeSettingStudentController::class, 'store']);
    Route::post('/update-feesettingstudent/{id}', [FeeSettingStudentController::class, 'update']);
    Route::get('/feesettingstudent-delete/{id}', [FeeSettingStudentController::class, 'destroy']);



    //feepaymentcancel
    Route::post('/feepaymentcancel', [FeePaymentCancelController::class, 'index']);
    Route::get('/get-byid-feepaymentcancel/{id}', [FeePaymentCancelController::class, 'show']);
    Route::post('/save-feepaymentcancel', [FeePaymentCancelController::class, 'store']);
    Route::post('/update-feepaymentcancel/{id}', [FeePaymentCancelController::class, 'update']);
    Route::get('/feepaymentcancel-delete/{id}', [FeePaymentCancelController::class, 'destroy']);



    Route::post('/sales-receipts', [ReceiptMasterController::class, 'index']);
    Route::get('/get-sales-receipt-byId/{id}', [ReceiptMasterController::class, 'show']);
    Route::post('/save-sales-receipt', [ReceiptMasterController::class, 'store']);
    Route::post('/update-sales-receipt/{id}', [ReceiptMasterController::class, 'update']);
    Route::get('/delete-sales-receipt/{id}', [ReceiptMasterController::class, 'destroy']);
    Route::post('/receipt-report', [ReceiptMasterController::class, 'receiptReport']);

    // Account Ledger
    Route::get('/all-account-ledgers/{id}', [AccountLedgerController::class, 'All']);
    Route::post('/account-ledgers', [AccountLedgerController::class, 'index']);
    Route::get('/get-account-ledger-byId/{id}', [AccountLedgerController::class, 'show']);
    Route::post('/save-account-ledger', [AccountLedgerController::class, 'store']);
    Route::post('/update-account-ledger/{id}', [AccountLedgerController::class, 'update']);
    Route::get('/delete-account-ledger/{id}', [AccountLedgerController::class, 'destroy']);
    Route::get('/save-default-accountledger', [AccountLedgerController::class, 'storedefaultdata']);
    Route::post('/bank-account-ledgers', [AccountLedgerController::class, 'bankledgers']);
    Route::post('/customer-supplier-account-ledgers', [AccountLedgerController::class, 'customersupplierLedgers']);
    Route::get('/get-ledger-balance', [AccountLedgerController::class, 'getLedgerBalance']);
    Route::post('/accountledger-detailed-report', [AccountLedgerController::class, 'AccountledgerDetailedReport']);
    Route::post('/address-book-report', [AccountLedgerController::class, 'addressBookReport']);
    Route::post('/day-book', [AccountLedgerController::class, 'DayBook']);
    Route::post('/generate-ledger-code', [AccountLedgerController::class, 'generateLedgerCode']);
    Route::post('/account-ledger-report', [AccountLedgerController::class, 'accountLedgerReport']);



    // AccountGroup
    Route::get('/accountgroups', [AccountGroupController::class, 'index']);
    Route::get('/get-accountgroup-byId/{id}', [AccountGroupController::class, 'show']);
    Route::post('/save-accountgroup', [AccountGroupController::class, 'store']);
    Route::post('/update-accountgroup/{id}', [AccountGroupController::class, 'update']);
    Route::get('/delete-accountgroup/{id}', [AccountGroupController::class, 'destroy']);
    Route::post('/bank-customer-supplier-accountgroups', [AccountGroupController::class, 'getAccountGroups']);
    Route::get('/save-default-accountgroup', [AccountGroupController::class, 'storedefaultdata']);
    Route::post('/accountgroup-detailed-report', [AccountGroupController::class, 'AccountgroupDetailedReport']);
    Route::post('/all-branch-group-ledger-balance', [AccountGroupController::class, 'BranchwsiecustomerSupplierbalance']);
    Route::get('/account-groups-chart/{groupId}', [AccountGroupController::class, 'accountGroupForChart']);
    Route::post('/account-group-report', [AccountGroupController::class, 'accountGroupReport']);


    // Payment Voucher
    Route::post('/payment-vouchers', [PaymentMasterController::class, 'index']);
    Route::get('/get-payment-voucher-byId/{id}', [PaymentMasterController::class, 'show']);
    Route::post('/save-payment-voucher', [PaymentMasterController::class, 'store']);
    Route::post('/update-payment-voucher/{id}', [PaymentMasterController::class, 'update']);
    Route::get('/delete-payment-voucher/{id}', [PaymentMasterController::class, 'destroy']);
    Route::post('/payment-report', [PaymentMasterController::class, 'paymentReport']);

    // Contra Voucher
    Route::post('/contra-vouchers', [ContraMasetrController::class, 'index']);
    Route::get('/get-contra-voucher-byId/{id}', [ContraMasetrController::class, 'show']);
    Route::post('/save-contra-voucher', [ContraMasetrController::class, 'store']);
    Route::post('/update-contra-voucher/{id}', [ContraMasetrController::class, 'update']);
    Route::get('/delete-contra-voucher/{id}', [ContraMasetrController::class, 'destroy']);
    Route::post('/contra-report', [ContraMasetrController::class, 'ContraReport']);
    // Journal Voucher
    Route::post('/journal-vouchers', [JournalMasetrController::class, 'index']);
    Route::get('/get-journal-voucher-byId/{id}', [JournalMasetrController::class, 'show']);
    Route::post('/save-journal-voucher', [JournalMasetrController::class, 'store']);
    Route::post('/update-journal-voucher/{id}', [JournalMasetrController::class, 'update']);
    Route::get('/delete-journal-voucher/{id}', [JournalMasetrController::class, 'destroy']);
    Route::post('journal-report', [JournalMasetrController::class, 'journalReport']);

    // Payable Voucher
    Route::post('/payable-vouchers', [PayableMasterController::class, 'index']);
    Route::get('/get-payable-voucher-byId/{id}', [PayableMasterController::class, 'show']);
    Route::post('/save-payable-voucher', [PayableMasterController::class, 'store']);
    Route::post('/update-payable-voucher/{id}', [PayableMasterController::class, 'update']);
    Route::get('/delete-payable-voucher/{id}', [PayableMasterController::class, 'destroy']);
    Route::post('/payable-voucher-report', [PayableMasterController::class, 'payableVoucherReport']);

    // Receivable Voucher
    Route::post('/receivable-vouchers', [ReceivableMasterController::class, 'index']);
    Route::get('/get-receivable-voucher-byId/{id}', [ReceivableMasterController::class, 'show']);
    Route::post('/save-receivable-voucher', [ReceivableMasterController::class, 'store']);
    Route::post('/update-receivable-voucher/{id}', [ReceivableMasterController::class, 'update']);
    Route::get('/delete-receivable-voucher/{id}', [ReceivableMasterController::class, 'destroy']);
    Route::post('/receivable-voucher-report', [ReceivableMasterController::class, 'receivableVoucherReport']);



    //designation

    Route::post('/designations', [DesignationController::class, 'index']);
    Route::get('/get-designation-byId/{id}', [DesignationController::class, 'show']);
    Route::post('/save-designation', [DesignationController::class, 'store']);
    Route::post('/update-designation/{id}', [DesignationController::class, 'update']);
    Route::get('/delete-designation/{id}', [DesignationController::class, 'destroy']);


    //timetable master
    Route::post('/save-timetable', [TimeTableMasterController::class, 'store']);
    Route::post('/timetables-by-year', [TimeTableMasterController::class, 'index']);
    Route::get('/timetable-byid/{id}', [TimeTableMasterController::class, 'show']);
    Route::post('/update-timetable/{id}', [TimeTableMasterController::class, 'update']);
    Route::get('/delete-timetable/{id}', [TimeTableMasterController::class, 'destroy']);
    Route::post('/gettimetableby-accyear', [TimeTableMasterController::class, 'getTimeTableByFilters']);


    //classdiary

    Route::post('/classdiary', [ClassDiaryController::class, 'index']);
    Route::get('/get-classdiary/{id}', [ClassDiaryController::class, 'show']);
    Route::post('/save-classdiary', [ClassDiaryController::class, 'store']);
    Route::post('/update-classdiary/{id}', [ClassDiaryController::class, 'update']);
    Route::get('/delete-classdiary/{id}', [ClassDiaryController::class, 'destroy']);
    Route::post('/get-classdiary-byadmno', [ClassDiaryController::class, 'getAdmissionClassDiary']);
    Route::post('/get-classdiary-bystd-div', [ClassDiaryController::class, 'getAdmissionClassDiaryBystdanddiv']);



    //employeecategory
    Route::post('/save-employeecategory', [EmployeeCategoryController::class, 'store']);
    Route::get('/employeecategory-byid/{id}', [EmployeeCategoryController::class, 'show']);
    Route::post('/employeecategories', [EmployeeCategoryController::class, 'index']);
    Route::post('/update-employeecategory/{id}', [EmployeeCategoryController::class, 'update']);
    Route::get('/delete-employeecategory/{id}', [EmployeeCategoryController::class, 'destroy']);



    //Feedmaster
    Route::post('/save-feedmaster', [FeedMasterController::class, 'store']);
    Route::post('/feedmaster', [FeedMasterController::class, 'index']);
    Route::get('/feedmaster-byid/{id}', [FeedMasterController::class, 'show']);
    Route::post('/update-feedmaster/{id}', [FeedMasterController::class, 'update']);
    Route::get('/delete-feedmaster/{id}', [FeedMasterController::class, 'destroy']);
    Route::post('/feed-report', [FeedMasterController::class, 'feedReport']);
    Route::post('/feed-action', [FeedMasterController::class, 'setAction']);
    Route::post('/notice-dashboard', [FeedMasterController::class, 'NoticeDashBoard']);



    //ExamTerm
    Route::post('/save-ExamTerm', [ExamTermController::class, 'store']);
    Route::get('/ExamTerms/{id}', [ExamTermController::class, 'index']);
    Route::get('/ExamTerm-byid/{id}', [ExamTermController::class, 'show']);
    Route::post('/update-ExamTerm/{id}', [ExamTermController::class, 'update']);
    Route::get('/delete-ExamTerm/{id}', [ExamTermController::class, 'destroy']);


    //ExamType
    Route::post('/save-ExamType', [ExamTypeController::class, 'store']);
    Route::get('/ExamTypes/{id}', [ExamTypeController::class, 'index']);
    Route::get('/ExamType-byid/{id}', [ExamTypeController::class, 'show']);
    Route::post('/update-ExamType/{id}', [ExamTypeController::class, 'update']);
    Route::get('/delete-ExamType/{id}', [ExamTypeController::class, 'destroy']);


    //Exam Grade Plan
    Route::get('/exam-grade-plans/{id}', [ExamGradePlanController::class, 'index']);
    Route::get('/exam-grade-plan-byid/{id}', [ExamGradePlanController::class, 'show']);
    Route::post('/save-exam-grade-plan', [ExamGradePlanController::class, 'store']);
    Route::post('/update-exam-grade-plan/{id}', [ExamGradePlanController::class, 'update']);
    Route::get('/delete-exam-grade-plan/{id}', [ExamGradePlanController::class, 'destroy']);
    Route::get('/exam-grade-plans-data/{branchId}', [ExamGradePlanController::class, 'getPlans']);



    //ExamGradeSettings
    Route::post('/save-ExamGradeSettings', [ExamGradeSettingsController::class, 'store']);
    Route::get('/ExamGradeSettings/{id}', [ExamGradeSettingsController::class, 'index']);
    Route::get('/ExamGradeSettings-byid/{id}', [ExamGradeSettingsController::class, 'show']);
    Route::post('/update-ExamGradeSettings/{id}', [ExamGradeSettingsController::class, 'update']);
    Route::get('/delete-ExamGradeSettings/{id}', [ExamGradeSettingsController::class, 'destroy']);

    // reports
    Route::prefix('student-report')->group(function () {
        Route::post('/', [ReportController::class, 'getReport']);
        Route::post('/by-filter', [ReportController::class, 'getReportByFilter']);
        Route::post('/admission', [ReportController::class, 'admissionReport']);
    });
    Route::post('/class-wise-attendance-report-byday', [ReportController::class, 'ClassWiseAttendanceReportByday']);
    Route::post('/class-wise-attendance-report-bymonth', [ReportController::class, 'ClassWiseAttendanceReportBymonth']);
    Route::post('/school-wise-attendance', [ReportController::class, 'SchoolWiseAttendance']);
    Route::post('/student-wise-attendance-report-bydate', [ReportController::class, 'StudentwiseAttendanceReportByDate']);
    Route::post('/student-wise-attendance-report-bymonth', [ReportController::class, 'StudentwiseAttendanceReportByMonth']);
    Route::post('/employee-report', [ReportController::class, 'EmployeeReport']);
    Route::post('/classwise-marklist-withterm-typesubject', [ReportController::class, 'ClasswiseMarkListwithTermTypeSubject']);
    Route::post('/classwise-marklist-with-termtype', [ReportController::class, 'ClasswiseMarkListwithTermType']);
    Route::post('/studentwise-marklist-term-type', [ReportController::class, 'StudentwiseMarkListTermType']);
    Route::post('/single-student-marklist-term-type', [ReportController::class, 'ExamMarkReportSingleStudent']);
    Route::post('/diary-for-student', [ReportController::class, 'forstudentsDiary']);
    Route::post('/class-strength-report', [ReportController::class, 'classStrengthReport']);
    Route::post('/students-relative-report', [ReportController::class, 'studentsRelativeReport']);
    Route::post('/subject-wise-exam-report', [ReportController::class, 'subjectWiseExamReport']);
    Route::post('/issued-books-report', [ReportController::class, 'getIssuedBooks']);
    Route::post('/overdue-books-report', [ReportController::class, 'getOverdueBooksReport']);
    Route::post('/student-wise-library-history', [ReportController::class, 'getStudentLibraryHistory']);
    Route::post('/staff-wise-library-history', [ReportController::class, 'getStaffLibraryHistory']);
    Route::post('/available-books-report', [ReportController::class, 'getAvailableBooksReport']);








    // Admission ,Current status,Bus register  these table compained api
    Route::post('/student-details-compained', [StudentAdmissionController::class, 'getStudentProfile']);

    // Suffix Prefix
    Route::get('/suffix-prefix-by-voucherType-yearId', [SuffixPrefixController::class, 'show']);
    Route::post('/save-suffix-prefix', [SuffixPrefixController::class, 'store']);
    Route::post('/update-suffix-prefix/{id}', [SuffixPrefixController::class, 'update']);
    Route::get('/delete-suffix-prefix/{id}', [SuffixPrefixController::class, 'destroy']);
    Route::get('/get-generated-voucherNo', [SuffixPrefixController::class, 'generateVoucher']);

    // Financial Year
    Route::post('/financial-years', [FinancialYearController::class, 'index']);
    Route::get('/get-financial-year-byId/{id}', [FinancialYearController::class, 'show']);
    Route::post('/save-financial-year', [FinancialYearController::class, 'store']);
    Route::post('/update-financial-year/{id}', [FinancialYearController::class, 'update']);
    Route::get('/delete-financial-year/{id}', [FinancialYearController::class, 'destroy']);
    Route::get('/toggle-financial-year-status/{id}', [FinancialYearController::class, 'toggleStatus']);

    Route::prefix('consession_type')->group(function () {
        Route::post('/store', [ConsessionController::class, 'store']);
        Route::post('/get-all', [ConsessionController::class, 'index']);
        Route::get('/{id}', [ConsessionController::class, 'show']);
        Route::post('/update/{id}', [ConsessionController::class, 'update']);
        Route::get('/delete/{id}', [ConsessionController::class, 'destroy']);
    });
    Route::prefix('fee-payment-cancel')->group(function () {
        Route::post('/store', [FeePaymentMasterController::class, 'feePaymentCancelstore']);
        Route::post('/show-by-branchId', [FeePaymentMasterController::class, 'feePaymentCancelindex']);
        // Route::get('/{id}', [FeePaymentMasterController::class, 'feePaymentCancelshow']);
        Route::post('/delete', [FeePaymentMasterController::class, 'feePaymentCanceldestroy']);
    });
    Route::post('/fee-collection-grid', [FeePaymentMasterController::class, 'feeCollectionGrid']);
    Route::post('/fee-payment-pending-paid-list', [FeePaymentMasterController::class, 'feePendingPaidList']);

    Route::post('/get-paid-byaccyearandadmno', [FeePaymentMasterController::class, 'getpaidFee']);
    Route::post('/getUnpaidfee-byadmno', [FeePaymentMasterController::class, 'getUnpaidFees']);
    Route::post('/feePaidList', [FeePaymentMasterController::class, 'feePaidList']);
    Route::post('/fee-collection-report', [FeePaymentMasterController::class, 'feeCollectionReport']);



    //classcharge
    Route::post('/save-classcharge', [ClassChargeController::class, 'store']);
    Route::get('/classcharge-byid/{id}', [ClassChargeController::class, 'show']);
    Route::post('/classcharges', [ClassChargeController::class, 'index']);
    Route::post('/update-classcharge/{id}', [ClassChargeController::class, 'update']);
    Route::get('/delete-classcharge/{id}', [ClassChargeController::class, 'destroy']);
    Route::post('/classcharge-report', [ClassChargeController::class, 'ClassChargeReport']);


    //material
    Route::post('/save-material', [MaterialController::class, 'store']);
    Route::post('/get-all-materials', [MaterialController::class, 'index']);
    Route::get('/material-byid/{id}', [MaterialController::class, 'show']);
    Route::post('/update-material/{id}', [MaterialController::class, 'update']);
    Route::get('/delete-material/{id}', [MaterialController::class, 'destroy']);
    Route::post('/class-wise-material-get', [MaterialController::class, 'getMaterialClasswise']);


    //visitorsregister
    Route::post('/save-visitorsregister', [VisitorsRegisterController::class, 'store']);
    Route::post('/update-visitorsregister/{id}', [VisitorsRegisterController::class, 'update']);
    Route::get('/visitorsregister-byid/{id}', [VisitorsRegisterController::class, 'show']);
    Route::post('/get-all-visitorsregister', [VisitorsRegisterController::class, 'index']);
    Route::get('/delete-visitorsregister/{id}', [VisitorsRegisterController::class, 'destroy']);
    Route::post('/visitors-Report', [VisitorsRegisterController::class, 'visitorsReport']);
    Route::post('/front-office-dashboard', [VisitorsRegisterController::class, 'FrontOfficeDashboard']);





    //complaintregister
    Route::post('/save-complaintregister', [ComplaintRegisterController::class, 'store']);
    Route::post('/update-complaintregister/{id}', [ComplaintRegisterController::class, 'update']);
    Route::post('/get-all-complaintregister', [ComplaintRegisterController::class, 'index']);
    Route::get('/complaintregister-byid/{id}', [ComplaintRegisterController::class, 'show']);
    Route::get('/delete-complaintregister/{id}', [ComplaintRegisterController::class, 'destroy']);
    Route::post('/complaint-register-report', [ComplaintRegisterController::class, 'complaintRegisterReport']);


    //calllogs
    Route::post('/save-calllogs', [CallLogsController::class, 'store']);
    Route::post('/update-calllogs/{id}', [CallLogsController::class, 'update']);
    Route::post('/get-all-calllogs', [CallLogsController::class, 'index']);
    Route::get('/calllogs-byid/{id}', [CallLogsController::class, 'show']);
    Route::get('/delete-calllogs/{id}', [CallLogsController::class, 'destroy']);
    Route::post('/calllogs-report', [CallLogsController::class, 'callLogsReport']);



    //couriersregister
    Route::post('/save-couriersregister', [CouriersRegisterController::class, 'store']);
    Route::post('/update-couriersregister/{id}', [CouriersRegisterController::class, 'update']);
    Route::get('/couriersregister-byid/{id}', [CouriersRegisterController::class, 'show']);
    Route::post('/get-all-couriersregister', [CouriersRegisterController::class, 'index']);
    Route::get('/delete-couriersregister/{id}', [CouriersRegisterController::class, 'destroy']);
    Route::post('/couriers-register-report', [CouriersRegisterController::class, 'couriersRegisterReport']);


    //appointmentregister
    Route::post('/save-appointmentregister', [AppointmentsRegisterController::class, 'store']);
    Route::post('/update-appointmentregister/{id}', [AppointmentsRegisterController::class, 'update']);
    Route::get('/appointmentregister-byid/{id}', [AppointmentsRegisterController::class, 'show']);
    Route::post('/get-all-appointmentregister', [AppointmentsRegisterController::class, 'index']);
    Route::get('/delete-appointmentregister/{id}', [AppointmentsRegisterController::class, 'destroy']);
    Route::post('/appointments-register-report', [AppointmentsRegisterController::class, 'appointmentsRegisterReport']);




    //dailylogs
    Route::post('/save-dailylogs', [DialylogsController::class, 'store']);
    Route::post('/update-dailylogs/{id}', [DialylogsController::class, 'update']);
    Route::get('/dailylogs-byid/{id}', [DialylogsController::class, 'show']);
    Route::post('/get-all-dailylogs', [DialylogsController::class, 'index']);
    Route::get('/delete-dailylogs/{id}', [DialylogsController::class, 'destroy']);
    Route::post('/dailylogs-report', [DialylogsController::class, 'dailyLogsReport']);



    //admissionenquiry
    Route::post('/save-admissionenquiry', [AdmissionEnquiryController::class, 'store']);
    Route::post('/update-admissionenquiry/{id}', [AdmissionEnquiryController::class, 'update']);
    Route::get('/admissionenquiry-byid/{id}', [AdmissionEnquiryController::class, 'show']);
    Route::post('/get-all-admissionenquiry', [AdmissionEnquiryController::class, 'index']);
    Route::get('/delete-admissionenquiry/{id}', [AdmissionEnquiryController::class, 'destroy']);
    Route::post('/admissionenquiry-registerno-generation', [AdmissionEnquiryController::class, 'AdmissionEnquirygenerateRegNo']);
    Route::post('/admissionenquiry-report', [AdmissionEnquiryController::class, 'admissionEnquiryReport']);




    //studentmedicare
    Route::post('/save-studentmedicare', [StudentMedicareController::class, 'store']);
    Route::post('/update-studentmedicare/{id}', [StudentMedicareController::class, 'update']);
    Route::get('/studentmedicare-byid/{id}', [StudentMedicareController::class, 'show']);
    Route::post('/get-all-studentmedicare', [StudentMedicareController::class, 'index']);
    Route::get('/delete-studentmedicare/{id}', [StudentMedicareController::class, 'destroy']);
    Route::post('/studentmedicare-report', [StudentMedicareController::class, 'report']);


    Route::prefix('student-permission')->group(function () {
        Route::post('/store', [StudentPermissionController::class, 'store']);
        Route::post('/update/{id}', [StudentPermissionController::class, 'update']);
        Route::post('/branch', [StudentPermissionController::class, 'index']);
        Route::get('/get-by-id/{id}', [StudentPermissionController::class, 'getById']);
        Route::get('/delete/{id}', [StudentPermissionController::class, 'destroy']);
        Route::post('/report', [StudentPermissionController::class, 'StudentPermissionReport']);
    });
    Route::prefix('student-certificate-record')->group(function () {
        Route::post('/store', [StudentCertificateRecordController::class, 'store']);
        Route::post('/update/{id}', [StudentCertificateRecordController::class, 'update']);
        Route::post('branch', [StudentCertificateRecordController::class, 'getByBranchId']);
        Route::get('/get-by-id/{id}', [StudentCertificateRecordController::class, 'getById']);
        Route::get('/delete/{id}', [StudentCertificateRecordController::class, 'destroy']);
        Route::post('/report', [StudentCertificateRecordController::class, 'report']);
    });
    Route::prefix('student-fee-remainders')->group(function () {
        Route::post('/store', [StudentFeeRemainderController::class, 'store']);
        Route::post('/update/{id}', [StudentFeeRemainderController::class, 'update']);
        Route::post('/branch', [StudentFeeRemainderController::class, 'getByBranchId']);
        Route::get('/get-by-id/{id}', [StudentFeeRemainderController::class, 'getById']);
        Route::get('/delete/{id}', [StudentFeeRemainderController::class, 'destroy']);
    });

    // User Privilege
    Route::post('/privileges', [UserPrivilegeController::class, 'index']);
    Route::get('/get-privileges-byId/{id}', [UserPrivilegeController::class, 'show']);
    Route::post('/save-privileges', [UserPrivilegeController::class, 'savePrivileges']);


    // Currency
    Route::get('/currencies', [CurrencyController::class, 'index']);
    Route::get('/get-currency-byId/{id}', [CurrencyController::class, 'show']);
    Route::post('/save-currency', [CurrencyController::class, 'store']);
    Route::post('/update-currency/{id}', [CurrencyController::class, 'update']);
    Route::get('/delete-currency/{id}', [CurrencyController::class, 'destroy']);
    Route::get('/currency-with-conversions', [CurrencyController::class, 'currency_with_conversion']);


    // Currency Conversion
    Route::get('/currency-conversions', [CurrencyConversionController::class, 'index']);
    Route::get('/get-currency-conversion-byId/{id}', [CurrencyConversionController::class, 'show']);
    Route::post('/save-currency-conversion', [CurrencyConversionController::class, 'store']);
    Route::post('/update-currency-conversion/{id}', [CurrencyConversionController::class, 'update']);
    Route::get('/delete-currency-conversion/{id}', [CurrencyConversionController::class, 'destroy']);

    //general reminder
    Route::prefix('general-reminder')->group(function () {
        Route::post('/all',  [GeneralReminderController::class, 'index']);
        Route::get('/show-byId/{id}', [GeneralReminderController::class, 'show']);
        Route::post('/store', [GeneralReminderController::class, 'store']);
        Route::delete('/delete/{id}', [GeneralReminderController::class, 'destroy']);
        Route::post('/update/{id}', [GeneralReminderController::class, 'update']);
    });
    //examscholasticterms
    Route::post('/save-examscholasticterms', [ExamScholasticTermsController::class, 'store']);
    Route::post('/update-examscholasticterms/{id}', [ExamScholasticTermsController::class, 'update']);
    Route::get('/get-examscholasticterms/{id}', [ExamScholasticTermsController::class, 'show']);
    Route::post('/examscholasticterms', [ExamScholasticTermsController::class, 'index']);
    Route::get('/delete-examscholasticterms/{id}', [ExamScholasticTermsController::class, 'destroy']);


    //examscholasticactivities
    Route::post('/save-examscholasticactivities', [ExamScholasticActivitiesController::class, 'store']);
    Route::post('/update-examscholasticactivities/{id}', [ExamScholasticActivitiesController::class, 'update']);
    Route::get('/get-examscholasticactivities-byid/{id}', [ExamScholasticActivitiesController::class, 'show']);
    Route::post('/examscholasticactivities', [ExamScholasticActivitiesController::class, 'index']);
    Route::get('/delete-examscholasticactivities/{id}', [ExamScholasticActivitiesController::class, 'destroy']);



    //examscholasticgradeentry
    Route::post('/save-examscholasticgradeentry', [ExamScholasticGradeEntryController::class, 'store']);
    Route::post('/update-examscholasticgradeentry/{id}', [ExamScholasticGradeEntryController::class, 'update']);
    Route::get('/get-examscholasticgradeentry-byid/{id}', [ExamScholasticGradeEntryController::class, 'show']);
    Route::post('/examscholasticgradeentry', [ExamScholasticGradeEntryController::class, 'index']);
    Route::get('/delete-examscholasticgradeentry/{id}', [ExamScholasticGradeEntryController::class, 'destroy']);


    //boardingpoint
    Route::post('/save-boardingpoint', [BoardingPointController::class, 'store']);
    Route::post('/update-boardingpoint/{id}', [BoardingPointController::class, 'update']);
    Route::get('/get-boardingpoint-byid/{id}', [BoardingPointController::class, 'show']);
    Route::post('/boardingpoints', [BoardingPointController::class, 'index']);
    Route::get('/delete-boardingpoint/{id}', [BoardingPointController::class, 'destroy']);
    Route::get('/get-boardingpoint-list/{id}', [BoardingPointController::class, 'getBoardingPointList']);

    Route::post('/std-div-from-accyear', [StudentAdmissionController::class, 'StudentData']);





    //transfercertificate
    Route::post('/save-transfercertificate', [TransferCertificateController::class, 'store']);
    Route::post('/update-transfercertificate/{id}', [TransferCertificateController::class, 'update']);
    Route::get('/get-transfercertificate-byid/{id}', [TransferCertificateController::class, 'show']);
    Route::post('/transfercertificate', [TransferCertificateController::class, 'index']);
    Route::get('/delete-transfercertificate/{id}', [TransferCertificateController::class, 'destroy']);

    //payhead
    Route::post('/save-payhead', [PayheadController::class, 'store']);
    Route::post('/update-payhead/{id}', [PayheadController::class, 'update']);
    Route::get('/payhead-byId/{id}', [PayheadController::class, 'show']);
    Route::post('/getall-payhead',  [PayheadController::class, 'index']);
    Route::get('/delete-payhead/{id}', [PayheadController::class, 'destroy']);
    Route::post('/payslip', [PayheadController::class, 'getPaySlip']);


    //salarysettings
    Route::post('/save-salarysettingsanddetaiils', [SalarySettingsController::class, 'store']);
    Route::post('/update-salarysettingsanddetails/{id}', [SalarySettingsController::class, 'update']);
    Route::get('/salarysettings-byId/{id}', [SalarySettingsController::class, 'show']);
    Route::post('/getall-salarysettings',  [SalarySettingsController::class, 'index']);
    Route::get('/delete-salarysettings/{id}', [SalarySettingsController::class, 'destroy']);
    Route::post('/salary-report', [SalarySettingsController::class, 'fillGrid']);





    //salaryadvancepayment
    Route::post('/save-salaryadvancepayment', [SalaryAdvancePaymentController::class, 'store']);
    Route::post('/update-salaryadvancepayment/{id}', [SalaryAdvancePaymentController::class, 'update']);
    Route::get('/salaryadvancepayment-byId/{id}', [SalaryAdvancePaymentController::class, 'show']);
    Route::post('/getall-salaryadvancepayment',  [SalaryAdvancePaymentController::class, 'index']);
    Route::get('/delete-salaryadvancepayment/{id}', [SalaryAdvancePaymentController::class, 'destroy']);


    //bonusdeductionmaster
    Route::post('/save-bonusdeductionmaster', [BonusDeductionMasterController::class, 'store']);
    Route::post('/update-bonusdeductionmaster/{id}', [BonusDeductionMasterController::class, 'update']);
    Route::get('/bonusdeductionmaster-byId/{id}', [BonusDeductionMasterController::class, 'show']);
    Route::post('/getall-bonusdeductionmaster',  [BonusDeductionMasterController::class, 'index']);
    Route::get('/delete-bonusdeductionmaster/{id}', [BonusDeductionMasterController::class, 'destroy']);




    //staffattendencemaster
    Route::post('/save-staffattendencemaster', [StaffAttendanceMasterController::class, 'store']);
    Route::post('/update-staffattendencemaster/{id}', [StaffAttendanceMasterController::class, 'update']);
    Route::get('/staffattendencemaster-byId/{id}', [StaffAttendanceMasterController::class, 'show']);
    Route::post('/getall-staffattendencemaster',  [StaffAttendanceMasterController::class, 'index']);
    Route::get('/delete-staffattendencemaster/{id}', [StaffAttendanceMasterController::class, 'destroy']);
    Route::post('/monthly-attandance-report', [StaffAttendanceMasterController::class, 'fillGrid']);
    Route::post('/staff-attandance-report', [StaffAttendanceMasterController::class, 'StaffAttendanceReport']);


    // TaxMaster
    Route::post('/tax-masters', [TaxMasterController::class, 'index']);
    Route::get('/get-tax-master-byId/{id}', [TaxMasterController::class, 'show']);
    Route::post('/save-tax-master', [TaxMasterController::class, 'store']);
    Route::post('/update-tax-master/{id}', [TaxMasterController::class, 'update']);
    Route::get('/delete-tax-master/{id}', [TaxMasterController::class, 'destroy']);


    //conductcertificate
    Route::post('/save-conductcertificate', [ConductCertificateController::class, 'store']);
    Route::post('/update-conductcertificate', [ConductCertificateController::class, 'update']);
    Route::get('/conductcertificates/{id}', [ConductCertificateController::class, 'index']);
    Route::get('/get-conductcertificate-byId/{id}', [ConductCertificateController::class, 'show']);
    Route::get('/delete-conductcertificate/{id}', [ConductCertificateController::class, 'destroy']);


    //studentabstract
    Route::post('/save-studentabstract', [StudentsAbstractController::class, 'store']);
    Route::post('/update-studentabstract', [StudentsAbstractController::class, 'update']);
    Route::get('/studentabstracts/{id}', [StudentsAbstractController::class, 'index']);
    Route::get('/get-studentabstract-byId/{id}', [StudentsAbstractController::class, 'show']);
    Route::get('/delete-studentabstract/{id}', [StudentsAbstractController::class, 'destroy']);

    //schoolcertificate
    Route::post('/save-schoolcertificate', [SchoolCertificateController::class, 'store']);
    Route::post('/update-schoolcertificate', [SchoolCertificateController::class, 'update']);
    Route::get('/schoolcertificates/{id}', [SchoolCertificateController::class, 'index']);
    Route::get('/get-schoolcertificate-byId/{id}', [SchoolCertificateController::class, 'show']);
    Route::get('/delete-schoolcertificate/{id}', [SchoolCertificateController::class, 'destroy']);


    //aadharenrollmentcertificate
    Route::post('/save-aadharenrollmentcertificate', [AadharEnrollmentCertificateController::class, 'store']);
    Route::post('/update-aadharenrollmentcertificate', [AadharEnrollmentCertificateController::class, 'update']);
    Route::get('/aadharenrollmentcertificates/{id}', [AadharEnrollmentCertificateController::class, 'index']);
    Route::get('/get-aadharenrollmentcertificate-byId/{id}', [AadharEnrollmentCertificateController::class, 'show']);
    Route::get('/delete-aadharenrollmentcertificate/{id}', [AadharEnrollmentCertificateController::class, 'destroy']);


    Route::post('/fee-history', [FeePaymentMasterController::class, 'feeHistory']);
    Route::post('/student-fee-reminder', [StudentFeeRemainderController::class, 'getReminder']);
    Route::post('/student-fee-reminder/update-status', [StudentFeeRemainderController::class, 'updateStatus']);
    Route::post('/student-profile', [StudentAdmissionController::class, 'getStudentProfileData']);
    Route::post('/exam-type-wise-report', [StudentAdmissionController::class, 'examTypeWiseReport']);
    Route::post('/term-wise-report', [StudentAdmissionController::class, 'termWiseReport']);


    //studentholiday
    Route::post('/save-studentholidayregister', [StudentHolidayRegisterController::class, 'store']);
    Route::post('/update-studentholidayregister/{id}', [StudentHolidayRegisterController::class, 'update']);
    Route::post('/studentholidayregister', [StudentHolidayRegisterController::class, 'index']);
    Route::get('/get-studentholidayregister-byId/{id}', [StudentHolidayRegisterController::class, 'show']);
    Route::get('/delete-studentholidayregister/{id}', [StudentHolidayRegisterController::class, 'destroy']);


    //staffholiday

    Route::post('/save-staffholidayregister', [StaffHolidayRegisterController::class, 'store']);
    Route::post('/update-staffholidayregister/{id}', [StaffHolidayRegisterController::class, 'update']);
    Route::post('/staffholidayregisters', [StaffHolidayRegisterController::class, 'index']);
    Route::get('/get-staffholidayregisters-byId/{id}', [StaffHolidayRegisterController::class, 'show']);
    Route::get('/delete-staffholidayregisters/{id}', [StaffHolidayRegisterController::class, 'destroy']);


    //salarymaster
    Route::post('/save-salarymasteranddetails', [SalaryMasterController::class, 'store']);
    Route::post('/update-salarymasteranddetails/{id}', [SalaryMasterController::class, 'update']);
    Route::get('/get-salarymaster-byId/{id}', [SalaryMasterController::class, 'show']);
    Route::post('/salarymasters', [SalaryMasterController::class, 'index']);
    Route::get('/delete-salarymaster/{id}', [SalaryMasterController::class, 'destroy']);



//librarycategory
    Route::post('/save-librarycategory', [LibraryCategoryController::class, 'store']);
    Route::post('/update-librarycategory/{id}', [LibraryCategoryController::class, 'update']);
    Route::get('/get-librarycategory-byId/{id}', [LibraryCategoryController::class, 'show']);
    Route::post('/librarycategories', [LibraryCategoryController::class, 'index']);
    Route::get('/delete-librarycategory/{id}', [LibraryCategoryController::class, 'destroy']);



    //librarybooks
    Route::post('/save-librarybooksanddetails', [LibraryBooksController::class, 'store']);
    Route::post('/update-librarybooksanddetails/{id}', [LibraryBooksController::class, 'update']);
    Route::get('/get-librarybooksanddetails-byId/{id}', [LibraryBooksController::class, 'show']);
    Route::post('/librarybooks', [LibraryBooksController::class, 'index']);
    Route::get('/delete-librarybooks/{id}', [LibraryBooksController::class, 'destroy']);
    Route::post('/check-book-status', [LibraryBooksController::class, 'checkBookAvailability']);





//libraryauthor
    Route::post('/save-libraryauthor', [LibraryAuthorController::class, 'store']);
    Route::post('/update-libraryauthor/{id}', [LibraryAuthorController::class, 'update']);
    Route::get('/get-libraryauthor-byId/{id}', [LibraryAuthorController::class, 'show']);
    Route::post('/libraryauthors', [LibraryAuthorController::class, 'index']);
    Route::get('/delete-libraryauthor/{id}', [LibraryAuthorController::class, 'destroy']);


//librarypublisher
    Route::post('/save-librarypublisher', [LibraryPublisherController::class, 'store']);
    Route::post('/update-librarypublisher/{id}', [LibraryPublisherController::class, 'update']);
    Route::get('/get-librarypublisher-byId/{id}', [LibraryPublisherController::class, 'show']);
    Route::post('/librarypublishers', [LibraryPublisherController::class, 'index']);
    Route::get('/delete-librarypublisher/{id}', [LibraryPublisherController::class, 'destroy']);


//librarybookissuestudents
    Route::post('/save-librarybookissuestudents', [LibraryBookIssueStudentsController::class, 'store']);
    Route::post('/update-librarybookissuestudents/{id}', [LibraryBookIssueStudentsController::class, 'update']);
    Route::get('/get-librarybookissuestudents-byId/{id}', [LibraryBookIssueStudentsController::class, 'show']);
    Route::post('/librarybookissuestudents', [LibraryBookIssueStudentsController::class, 'index']);
    Route::get('/delete-librarybookissuestudents/{id}', [LibraryBookIssueStudentsController::class, 'destroy']);


//LibraryBookReturnStudents
    Route::post('/save-libraryBookReturnStudents', [LibraryBookReturnStudentsController::class, 'store']);
    Route::post('/update-libraryBookReturnStudents/{id}', [LibraryBookReturnStudentsController::class, 'update']);
    Route::get('/get-libraryBookReturnStudents-byId/{id}', [LibraryBookReturnStudentsController::class, 'show']);
    Route::post('/libraryBookReturnStudents', [LibraryBookReturnStudentsController::class, 'index']);
    Route::get('/delete-libraryBookReturnStudents/{id}', [LibraryBookReturnStudentsController::class, 'destroy']);



//librarybookissuestaff
    Route::post('/save-librarybookissuestaff', [LibraryBookIssueStaffController::class, 'store']);
    Route::post('/update-librarybookissuestaff/{id}', [LibraryBookIssueStaffController::class, 'update']);
    Route::get('/get-librarybookissuestaff-byId/{id}', [LibraryBookIssueStaffController::class, 'show']);
    Route::post('/librarybookissuestaffs', [LibraryBookIssueStaffController::class, 'index']);
    Route::get('/delete-librarybookissuestaff/{id}', [LibraryBookIssueStaffController::class, 'destroy']);



//librarybookreturnstaff
    Route::post('/save-librarybookreturnstaff', [LibraryBookReturnStaffController::class, 'store']);
    Route::post('/update-librarybookreturnstaff/{id}', [LibraryBookReturnStaffController::class, 'update']);
    Route::get('/get-librarybookreturnstaff-byId/{id}', [LibraryBookReturnStaffController::class, 'show']);
    Route::post('/librarybookreturnstaffs', [LibraryBookReturnStaffController::class, 'index']);
    Route::get('/delete-librarybookreturnstaff/{id}', [LibraryBookReturnStaffController::class, 'destroy']);


//calendarcategory
    Route::post('/save-calendarcategory', [CalendarCategoryController::class, 'store']);
    Route::post('/update-calendarcategory/{id}', [CalendarCategoryController::class, 'update']);
    Route::get('/get-calendarcategory-byId/{id}', [CalendarCategoryController::class, 'show']);
    Route::get('/calendarcategory/{id}', [CalendarCategoryController::class, 'index']);
    Route::get('/delete-calendarcategory/{id}', [CalendarCategoryController::class, 'destroy']);



//schoolcalendar
    Route::post('/save-schoolcalendar', [SchoolCalendarController::class, 'store']);
    Route::post('/update-schoolcalendar/{id}', [SchoolCalendarController::class, 'update']);
    Route::get('/get-schoolcalendar-byId/{id}', [SchoolCalendarController::class, 'show']);
    Route::get('/schoolcalendar/{id}', [SchoolCalendarController::class, 'index']);
    Route::get('/delete-schoolcalendar/{id}', [SchoolCalendarController::class, 'destroy']);









});
