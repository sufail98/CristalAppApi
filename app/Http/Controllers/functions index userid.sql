begin;
DROP FUNCTION IF EXISTS public.get_all_aadhar_enrollment_certificate;

CREATE OR REPLACE FUNCTION public.get_all_aadhar_enrollment_certificate(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "CertificateId" bigint,
    "AccYear" character varying,
    "Admno" character varying,
    "IssueDate" date,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        t."CertificateId",
        t."AccYear",
        t."Admno",
        t."IssueDate",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM "tbl_AadharEnrollmentCertificate" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (userId IS NULL OR t."CreatedUser" = userId::varchar)
    ORDER BY t."CertificateId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_accyears;

CREATE OR REPLACE FUNCTION public.get_all_accyears(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "AccYearId" numeric,
    "AccYear" character varying,
    "fromDate" date,
    "toDate" date,
    status boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$
    SELECT
        a."AccYearId",
        a."AccYear",
        a."fromDate",
        a."toDate",
        a.status,
        a."branchId",
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser"
    FROM public."tbl_AccYear" a
    WHERE 
        (p_branchid IS NULL OR a."branchId" = p_branchid)
        AND (userId IS NULL OR a."CreatedUser" = userId::varchar)
    ORDER BY a."AccYearId";
$function$;

DROP FUNCTION IF EXISTS public.get_admission_enquiry_list;

CREATE OR REPLACE FUNCTION public.get_admission_enquiry_list(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "EnquiryId" numeric,
    "AccYear" character varying,
    "RegistrationNo" character varying,
    "Edate" date,
    "Name" character varying,
    "FatherName" character varying,
    "PlaceId" numeric,
    "PhoneNo" character varying,
    "MobileNo" character varying,
    "StandardId" numeric,
    "DOB" date,
    "Lastdate" date,
    "Tentativedate" date,
    "JoinedStatus" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "VoucherNo" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        t."EnquiryId",
        t."AccYear",
        t."RegistrationNo",
        t."Edate",
        t."Name",
        t."FatherName",
        t."PlaceId",
        t."PhoneNo",
        t."MobileNo",
        t."StandardId",
        t."DOB",
        t."Lastdate",
        t."Tentativedate",
        t."JoinedStatus",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser",
        t."VoucherNo"
    FROM public."tbl_FO_AdmissionEnquiry" t
    WHERE
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (userId IS NULL OR t."CreatedUser" = userId::varchar)
    ORDER BY t."EnquiryId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_appointments_register;

CREATE OR REPLACE FUNCTION public.get_all_appointments_register(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "AppointmentsRegisterId" bigint,
    visitor_id integer,
    "visitorName" character varying,
    "Address" character varying,
    "Phone" character varying,
    "idProof" character varying,
    staff_id character varying,
    meeting_date date,
    meeting_time timestamp without time zone,
    purpose text,
    status character varying,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        ar."AppointmentsRegisterId",
        ar.visitor_id,
        ar."visitorName",
        ar."Address",
        ar."Phone",
        ar."idProof",
        ar.staff_id,
        ar.meeting_date,
        ar.meeting_time,
        ar.purpose,
        ar.status,
        ar."CreatedDate",
        ar."CreatedUser",
        ar."ModifiedDate",
        ar."ModifiedUser",
        ar."branchId"
    FROM public."tbl_FO_AppointmentsRegister" ar
    WHERE 
        (p_branchid IS NULL OR ar."branchId" = p_branchid)
        AND (userId IS NULL OR ar."CreatedUser" = userId::varchar)
    ORDER BY ar."AppointmentsRegisterId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_bonus_deduction_details;

CREATE OR REPLACE FUNCTION public.get_all_bonus_deduction_details(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "bonusDeductionDetailsId" bigint,
    "bonusDeductionMasterId" integer,
    date date,
    month date,
    "employeeId" integer,
    "employeeName" character varying,
    bonus numeric,
    deduction numeric,
    "bonusNarration" character varying,
    "deductionNarration" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        d."bonusDeductionDetailsId",
        d."bonusDeductionMasterId",
        m."date",
        m."month",
        d."employeeId",
        e."employeeName",
        d.bonus,
        d.deduction,
        d."bonusNarration",
        d."deductionNarration",
        d."branchId",
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser"
    FROM public."tbl_BonusDeductionDetails" d

    LEFT JOIN public."tbl_Employee" e
        ON e."employeeId" = d."employeeId"

    LEFT JOIN public."tbl_BonusDeductionMaster" m
        ON m."bonusDeductionMasterId" = d."bonusDeductionMasterId"

    WHERE 
        (p_branchid IS NULL OR d."branchId" = p_branchid)
        AND (userId IS NULL OR d."CreatedUser" = userId::varchar)

    ORDER BY d."bonusDeductionDetailsId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_bonus_deduction_master;

CREATE OR REPLACE FUNCTION public.get_all_bonus_deduction_master(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "bonusDeductionMasterId" bigint,
    date date,
    month date,
    narration character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        m."bonusDeductionMasterId",
        m."date",
        m."month",
        m.narration,
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser"
    FROM public."tbl_BonusDeductionMaster" m
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (userId IS NULL OR m."CreatedUser" = userId::varchar)
    ORDER BY m."bonusDeductionMasterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_branch;

CREATE OR REPLACE FUNCTION public.get_all_branch(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "branchId" bigint,
    "currencyId" integer,
    "branchName" character varying,
    place character varying,
    "post_Pin" character varying,
    "District" character varying,
    "State" character varying,
    "Phone1" character varying,
    "Phone2" character varying,
    "Mobile" character varying,
    "Email" character varying,
    "Website" character varying,
    "Sector" character varying,
    "BoardDist" character varying,
    "MinWorkDays" numeric,
    "WSun" boolean,
    "WMon" boolean,
    "WTue" boolean,
    "WWed" boolean,
    "WThur" boolean,
    "WFri" boolean,
    "WSat" boolean,
    "BranchHead" character varying,
    "TaxNo" character varying,
    "panNo" character varying,
    logo character varying,
    "startDate" date,
    "mainBranch" boolean,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$
    SELECT 
        b.*
    FROM public."tbl_Branch" b
    WHERE 
        (p_branchid IS NULL OR b."branchId" = p_branchid)
        AND (userId IS NULL OR b."CreatedUser" = userId::varchar)
    ORDER BY b."branchId" ASC;
$function$;


DROP FUNCTION IF EXISTS public.admission_enquiry_report;

CREATE OR REPLACE FUNCTION public.admission_enquiry_report(
    p_accyear character varying DEFAULT NULL,
    p_class numeric DEFAULT NULL,
    p_status boolean DEFAULT NULL,
    p_place numeric DEFAULT NULL,
    p_name character varying DEFAULT NULL,
    p_fromdate date DEFAULT NULL,
    p_todate date DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "EnquiryId" numeric,
    "AccYear" character varying,
    "RegistrationNo" character varying,
    "Edate" date,
    "Name" character varying,
    "FatherName" character varying,
    "PlaceId" numeric,
    "PhoneNo" character varying,
    "MobileNo" character varying,
    "StandardId" numeric,
    "DOB" date,
    "Lastdate" date,
    "Tentativedate" date,
    "JoinedStatus" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "VoucherNo" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        a."EnquiryId",
        a."AccYear",
        a."RegistrationNo",
        a."Edate",
        a."Name",
        a."FatherName",
        a."PlaceId",
        a."PhoneNo",
        a."MobileNo",
        a."StandardId",
        a."DOB",
        a."Lastdate",
        a."Tentativedate",
        a."JoinedStatus",
        a."branchId",
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser",
        a."VoucherNo"
    FROM public."tbl_FO_AdmissionEnquiry" a
    WHERE 
        (p_accyear IS NULL OR a."AccYear" = p_accyear)

        AND (p_class IS NULL OR a."StandardId" = p_class::numeric)

        AND (p_status IS NULL OR a."JoinedStatus" = p_status::boolean)

        AND (p_place IS NULL OR a."PlaceId" = p_place::numeric)

        AND (p_name IS NULL OR a."Name" ILIKE '%' || p_name || '%')

        AND (
              (p_fromdate IS NULL AND p_todate IS NULL)
              OR a."Edate" BETWEEN p_fromdate AND p_todate
            )

        -- ✅ only user filter
        AND (userId IS NULL OR a."CreatedUser" = userId::varchar)

    ORDER BY a."Edate" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_busregister;

CREATE OR REPLACE FUNCTION public.get_all_busregister(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "BusRegisterId" numeric,
    "AdmNo" character varying,
    "VehicleId" numeric,
    "RouteId" numeric,
    "BoardingPointId" numeric,
    "DOJ" date,
    "Fare" numeric,
    "Remark" character varying,
    "Status" boolean,
    "AccYear" character varying,
    "StandardId" numeric,
    "DivisionId" numeric,
    "UpdateStatus" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$
    SELECT
        br."BusRegisterId",
        br."AdmNo",
        br."VehicleId",
        br."RouteId",
        br."BoardingPointId",
        br."DOJ",
        br."Fare",
        br."Remark",
        br."Status",
        br."AccYear",
        br."StandardId",
        br."DivisionId",
        br."UpdateStatus",
        br."branchId",
        br."CreatedDate",
        br."CreatedUser",
        br."ModifiedDate",
        br."ModifiedUser"
    FROM public."tbl_BusRegister" br
    WHERE 
        (p_branchid IS NULL OR br."branchId" = p_branchid)
        AND (userId IS NULL OR br."CreatedUser" = userId::varchar)
    ORDER BY br."BusRegisterId" DESC;
$function$;


DROP FUNCTION IF EXISTS public.busregisterreportfill;

CREATE OR REPLACE FUNCTION public.busregisterreportfill(
    p_accyear character varying,
    p_standardid numeric,
    p_divisionid numeric,
    p_vehicleid numeric,
    p_routeid numeric,
    p_boardingpointid numeric,
    p_placeid numeric,
    p_orderby character varying,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "AdmNo" character varying,
    "Name" character varying,
    "Father" character varying,
    "Standard" character varying,
    "Division" character varying,
    "Mobile" character varying,
    "BoardingPoint" character varying,
    "Fare" numeric,
    "Place" character varying,
    "VehicleNo" character varying,
    "Route" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

RETURN QUERY
SELECT 
    A."Admno",
    A."Name",
    A."Father",
    STD."Standard",
    D."Division",
    A."Mobile",
    P."Place" AS "BoardingPoint",
    B."Fare",
    PL."Place" AS "Place",
    V."VehicleNo",
    R."Route"

FROM "tbl_StudentAdmission" A
JOIN "tbl_CurrentStatus" CS ON CS."Admno" = A."Admno"
JOIN "tbl_Division" D ON D."DivisionId" = CS."DivisionId"
JOIN "tbl_Standard" STD ON STD."StandardId" = CS."StandardId"
JOIN "tbl_BusRegister" B ON B."AdmNo" = A."Admno"
                         AND B."AccYear" = CS."AccYear"
JOIN "tbl_VehicleRegister" V ON V."VehicleId" = B."VehicleId"
JOIN "tbl_Route" R ON R."RouteId" = B."RouteId"
JOIN "tbl_Place" PL ON PL."PlaceId" = A."PlaceId"

LEFT JOIN "tbl_Place" P ON P."PlaceId" = A."PlaceId"

WHERE CS."ActiveStatus" = 'Tc Not Issued'
AND A."BusStatus" = true
AND CS."AccYear" = p_accyear

AND (p_standardid = 0 OR CS."StandardId" = p_standardid)
AND (p_divisionid = 0 OR CS."DivisionId" = p_divisionid)
AND (p_vehicleid = 0 OR B."VehicleId" = p_vehicleid)
AND (p_routeid = 0 OR R."RouteId" = p_routeid)
AND (p_placeid = 0 OR PL."PlaceId" = p_placeid)

-- ✅ NEW USER FILTER
AND (userId IS NULL OR A."CreatedUser" = userId::varchar)

ORDER BY
    STD."OrderNo",
    D."DivisionId",
    CASE 
        WHEN p_orderby = 'Admno' THEN A."Scode"::TEXT
        WHEN p_orderby = 'Name' THEN A."Name"
        WHEN p_orderby = 'Gender,Name' THEN A."Gender"
        ELSE A."Name"
    END,
    A."Name";

END;
$function$;


DROP FUNCTION IF EXISTS public.appointments_register_report;

CREATE OR REPLACE FUNCTION public.appointments_register_report(
    fromdate date DEFAULT NULL,
    todate date DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS SETOF "tbl_FO_AppointmentsRegister"
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT *
    FROM public."tbl_FO_AppointmentsRegister" a
    WHERE 
        (fromdate IS NULL OR a.meeting_date >= fromdate)
        AND (todate IS NULL OR a.meeting_date <= todate)

        -- ✅ NEW USER FILTER
        AND (userId IS NULL OR a."CreatedUser" = userId::varchar)

    ORDER BY a.meeting_date DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_call_logs;

CREATE OR REPLACE FUNCTION public.get_all_call_logs(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "CallLogId" bigint,
    caller_name character varying,
    phone character varying,
    call_type character varying,
    purpose text,
    message text,
    forwarded_to character varying,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        t."CallLogId",
        t.caller_name,
        t.phone,
        t.call_type,
        t.purpose,
        t.message,
        t.forwarded_to,
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser",
        t."branchId"
    FROM public."tbl_FO_CallLogs" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (userId IS NULL OR t."CreatedUser" = userId::varchar)
    ORDER BY t."CallLogId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.calllogs_report;

CREATE OR REPLACE FUNCTION public.calllogs_report(
    fromdate date DEFAULT NULL,
    todate date DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "CallLogId" bigint,
    caller_name character varying,
    phone character varying,
    call_type character varying,
    purpose text,
    message text,
    forwarded_to character varying,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        c."CallLogId",
        c.caller_name,
        c.phone,
        c.call_type,
        c.purpose,
        c.message,
        c.forwarded_to,
        c."CreatedDate",
        c."CreatedUser",
        c."ModifiedDate",
        c."ModifiedUser",
        c."branchId"
    FROM public."tbl_FO_CallLogs" c
    WHERE 
        (fromdate IS NULL OR c."CreatedDate"::date >= fromdate)
        AND (todate IS NULL OR c."CreatedDate"::date <= todate)

        -- ✅ NEW USER FILTER
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar)

    ORDER BY c."CreatedDate" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_castes;

CREATE OR REPLACE FUNCTION public.get_all_castes(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "CasteId" numeric,
    "Caste" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        c."CasteId",
        c."Caste",
        c."branchId",
        c."CreatedDate",
        c."CreatedUser",
        c."ModifiedDate",
        c."ModifiedUser"
    FROM public."tbl_Caste" c
    WHERE 
        (p_branchid IS NULL OR c."branchId" = p_branchid)
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar)
    ORDER BY c."CasteId";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_classcharge;

CREATE OR REPLACE FUNCTION public.get_all_classcharge(
    p_branchid integer DEFAULT NULL,
    p_accyear character varying DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "ClassChargeId" character varying,
    "AccYear" character varying,
    "EmployeeId" character varying,
    "EmployeeName" character varying,
    "StandardId" integer,
    "StandardName" character varying,
    "DivisionId" integer,
    "DivisionName" character varying,
    "Remark" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        c."ClassChargeId",
        ay."AccYear",
        c."EmployeeId",
        e."employeeName",
        c."StandardId",
        s."Standard" AS "StandardName",
        c."DivisionId",
        d."Division" AS "DivisionName",
        c."Remark",
        c."Status",
        c."branchId",
        c."CreatedDate",
        c."CreatedUser",
        c."ModifiedDate",
        c."ModifiedUser"
    FROM public."tbl_ClassCharge" c

    LEFT JOIN public."tbl_AccYear" ay
        ON ay."AccYear" = c."AccYear"

    LEFT JOIN public."tbl_Employee" e
        ON e."employeeId"::varchar = c."EmployeeId"

    LEFT JOIN public."tbl_Standard" s
        ON s."StandardId" = c."StandardId"

    LEFT JOIN public."tbl_Division" d
        ON d."DivisionId" = c."DivisionId"

    WHERE
        (p_branchid IS NULL OR c."branchId" = p_branchid)
        AND (p_accyear IS NULL OR ay."AccYear" = p_accyear)

        -- ✅ NEW USER FILTER
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar)

    ORDER BY c."CreatedDate" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_classdiary;

CREATE OR REPLACE FUNCTION public.get_all_classdiary(
    p_branchid integer DEFAULT NULL,
    p_accyear character varying DEFAULT NULL,
    p_fromdate date DEFAULT NULL,
    p_todate date DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "diaryId" bigint,
    "AccYear" character varying,
    "StandardId" integer,
    "Standard" character varying,
    "DivisionId" integer,
    "Division" character varying,
    "SubjectId" integer,
    "SubjectName" character varying,
    "EmployeeId" character varying,
    "employeeName" character varying,
    "diaryType" character varying,
    "diaryTitle" character varying,
    "Description" text,
    "diaryDate" date,
    "dueDate" date,
    "isActive" boolean,
    "isFavourite" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifedDate" timestamp without time zone,
    "ModifedUser" character varying,
    files json
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        cd."diaryId",
        COALESCE(ay."AccYear", cd."AccYear") AS "AccYear",
        cd."StandardId",
        s."Standard",
        cd."DivisionId",
        d."Division",
        cd."SubjectId",
        t."SubjectName",
        cd."EmployeeId",
        e."employeeName",
        cd."diaryType",
        cd."diaryTitle",
        cd."Description",
        cd."diaryDate",
        cd."dueDate",
        cd."isActive",
        cd."isFavourite",
        cd."branchId",
        cd."CreatedDate",
        cd."CreatedUser",
        cd."ModifedDate",
        cd."ModifedUser",
        cd.files
    FROM public."tbl_ClassDiary" cd

    LEFT JOIN public."tbl_AccYear" ay
        ON ay."AccYear" = cd."AccYear"

    LEFT JOIN public."tbl_Standard" s
        ON s."StandardId" = cd."StandardId"

    LEFT JOIN public."tbl_Division" d
        ON d."DivisionId" = cd."DivisionId"

    LEFT JOIN public."tbl_Subject" t
        ON t."SubjectId" = cd."SubjectId"

    LEFT JOIN public."tbl_Employee" e
        ON e."employeeId"::varchar = cd."EmployeeId"

    WHERE
        (p_branchid IS NULL OR cd."branchId" = p_branchid)
        AND (p_accyear IS NULL OR COALESCE(ay."AccYear", cd."AccYear") = p_accyear)
        AND (p_fromdate IS NULL OR cd."diaryDate" >= p_fromdate)
        AND (p_todate IS NULL OR cd."diaryDate" <= p_todate)

        -- ✅ NEW USER FILTER
        AND (userId IS NULL OR cd."CreatedUser" = userId::varchar)

    ORDER BY cd."diaryId" DESC;

END;
$function$;

DROP FUNCTION IF EXISTS public.get_admission_classdiary;

CREATE OR REPLACE FUNCTION public.get_admission_classdiary(
    admno character varying,
    accyear character varying,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "AdmissionId" integer,
    "AccYear" character varying,
    "Admno" character varying,
    "Scode" numeric,
    "SectionId" numeric,
    "Name" character varying,
    "Gender" character varying,
    "AadharNo" character varying,
    "Father" character varying,
    "Mother" character varying,
    "Guardian" character varying,
    "Relation" character varying,
    "Occupation" character varying,
    "HouseName" character varying,
    "Street" character varying,
    "PlaceId" numeric,
    "PostId" numeric,
    "DistrictId" numeric,
    "StateId" numeric,
    "NationalityId" numeric,
    "LandPhone" character varying,
    "Mobile" character varying,
    "Email" character varying,
    "PreTcNo" character varying,
    "PreTcDate" date,
    "PretcSchool" character varying,
    "DOJ" date,
    "DOB" date,
    "BloodGroup" character varying,
    "ReligionId" numeric,
    "CategoryId" numeric,
    "CasteId" numeric,
    "StdIdonAdm" numeric,
    "DivIdonAdm" numeric,
    "MadrassaAdmNo" character varying,
    "MadrassaStdid" numeric,
    "MadrassaDivId" numeric,
    "MediumId" numeric,
    "FirstLanId" numeric,
    "SecondLanId" numeric,
    "MotherTongueId" numeric,
    "Deformity" character varying,
    "IdentityMark1" character varying,
    "IdentityMark2" character varying,
    "TcNumber" character varying,
    "TcDate" date,
    "TcStdId" numeric,
    "TcDivId" numeric,
    "ConsessionTypeId" numeric,
    "RelativeStatus" boolean,
    "BusStatus" boolean,
    "ActiveStatus" character varying,
    "VaccinationDate" date,
    "MotherMobile" character varying,
    "BankName" character varying,
    "AccountNo" character varying,
    "ArtsSchool" character varying,
    "ArtsDistrict" character varying,
    "ArtsState" character varying,
    "ArtsNational" character varying,
    "SportsSchool" character varying,
    "SportsDistrict" character varying,
    "SportsState" character varying,
    "SportsNational" character varying,
    "PreviousClass" character varying,
    "HostelStatus" boolean,
    "DOBInWords" character varying,
    "PlaceofBirth" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "PassportNo" character varying,
    "PassportExpiry" date,
    "IqamaNo" character varying,
    "IqamaExpiry" date,
    "FatherIqamaNo" character varying,
    "MotherIqamaNo" character varying,
    "Image" character varying,

    -- diary part
    "diaryId" bigint,
    "AccYear_cd" character varying,
    "StandardId" integer,
    "DivisionId" integer,
    "SubjectId" integer,
    "EmployeeId" character varying,
    "diaryType" character varying,
    "diaryTitle" character varying,
    "Description" text,
    "diaryDate" date,
    "dueDate" date,
    "isActive" boolean,
    "isFavourite" boolean,
    "branchId_cd" integer,
    "CreatedDate_cd" timestamp without time zone,
    "CreatedUser_cd" character varying,
    "ModifiedDate_cd" timestamp without time zone,
    "ModifiedUser_cd" character varying,
    files json
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        -- ✅ NO a.* (explicit mapping required)
        a."AdmissionId",
        a."AccYear",
        a."Admno",
        a."Scode",
        a."SectionId",
        a."Name",
        a."Gender",
        a."AadharNo",
        a."Father",
        a."Mother",
        a."Guardian",
        a."Relation",
        a."Occupation",
        a."HouseName",
        a."Street",
        a."PlaceId",
        a."PostId",
        a."DistrictId",
        a."StateId",
        a."NationalityId",
        a."LandPhone",
        a."Mobile",
        a."Email",
        a."PreTcNo",
        a."PreTcDate",
        a."PretcSchool",
        a."DOJ",
        a."DOB",
        a."BloodGroup",
        a."ReligionId",
        a."CategoryId",
        a."CasteId",
        a."StdIdonAdm",
        a."DivIdonAdm",
        a."MadrassaAdmNo",
        a."MadrassaStdid",
        a."MadrassaDivId",
        a."MediumId",
        a."FirstLanId",
        a."SecondLanId",
        a."MotherTongueId",
        a."Deformity",
        a."IdentityMark1",
        a."IdentityMark2",
        a."TcNumber",
        a."TcDate",
        a."TcStdId",
        a."TcDivId",
        a."ConsessionTypeId",
        a."RelativeStatus",
        a."BusStatus",
        a."ActiveStatus",
        a."VaccinationDate",
        a."MotherMobile",
        a."BankName",
        a."AccountNo",
        a."ArtsSchool",
        a."ArtsDistrict",
        a."ArtsState",
        a."ArtsNational",
        a."SportsSchool",
        a."SportsDistrict",
        a."SportsState",
        a."SportsNational",
        a."PreviousClass",
        a."HostelStatus",
        a."DOBInWords",
        a."PlaceofBirth",
        a."branchId",
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser",
        a."PassportNo",
        a."PassportExpiry",
        a."IqamaNo",
        a."IqamaExpiry",
        a."FatherIqamaNo",
        a."MotherIqamaNo",
        a."Image",

        c."diaryId",
        c."AccYear",
        c."StandardId",
        c."DivisionId",
        c."SubjectId",
        c."EmployeeId",
        c."diaryType",
        c."diaryTitle",
        c."Description",
        c."diaryDate",
        c."dueDate",
        c."isActive",
        c."isFavourite",
        c."branchId",
        c."CreatedDate",
        c."CreatedUser",
        c."ModifedDate",
        c."ModifedUser",
        c."files"

    FROM public."tbl_StudentAdmission" a
    JOIN public."tbl_ClassDiary" c
        ON a."StdIdonAdm" = c."StandardId"
    WHERE 
        a."Admno" = admno
        AND a."AccYear" = accyear
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar);

END;
$function$;


DROP FUNCTION IF EXISTS public.get_classdiary_by_std_div;

CREATE OR REPLACE FUNCTION public.get_classdiary_by_std_div(
    p_accyear character varying,
    p_standardid integer,
    p_divisionid integer,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "diaryId" bigint,
    "AccYear" character varying,
    "StandardId" integer,
    "DivisionId" integer,
    "SubjectId" integer,
    "EmployeeId" character varying,
    "diaryType" character varying,
    "diaryTitle" character varying,
    "Description" text,
    "diaryDate" date,
    "dueDate" date,
    "isActive" boolean,
    "isFavourite" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifedDate" timestamp without time zone,
    "ModifedUser" character varying,
    files json,
    "Standard" character varying,
    "Division" character varying
)
LANGUAGE sql
AS $function$
SELECT 
    c."diaryId",
    c."AccYear",
    c."StandardId",
    c."DivisionId",
    c."SubjectId",
    c."EmployeeId",
    c."diaryType",
    c."diaryTitle",
    c."Description",
    c."diaryDate",
    c."dueDate",
    c."isActive",
    c."isFavourite",
    c."branchId",
    c."CreatedDate",
    c."CreatedUser",
    c."ModifedDate",
    c."ModifedUser",
    c.files,
    s."Standard",
    d."Division"
FROM public."tbl_ClassDiary" c
JOIN public."tbl_Standard" s
    ON c."StandardId" = s."StandardId"
JOIN public."tbl_Division" d
    ON c."DivisionId" = d."DivisionId"
WHERE 
    c."AccYear" = p_accyear
    AND c."StandardId" = p_standardid
    AND c."DivisionId" = p_divisionid

    -- ✅ user filter
    AND (userId IS NULL OR c."CreatedUser" = userId::varchar);
$function$;


DROP FUNCTION IF EXISTS public.get_all_complaint_register;

CREATE OR REPLACE FUNCTION public.get_all_complaint_register(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "ComplaintRegisterId" bigint,
    name character varying,
    phone character varying,
    category character varying,
    complaint text,
    priority character varying,
    assigned_to character varying,
    status character varying,
    remarks text,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        t."ComplaintRegisterId",
        t.name,
        t.phone,
        t.category,
        t.complaint,
        t.priority,
        t.assigned_to,
        t.status,
        t.remarks,
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser",
        t."branchId"
    FROM public."tbl_FO_ComplaintRegister" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)

        -- ✅ user filter
        AND (userId IS NULL OR t."CreatedUser" = userId::varchar)

    ORDER BY t."ComplaintRegisterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.complaint_register_report;

CREATE OR REPLACE FUNCTION public.complaint_register_report(
    fromdate date DEFAULT NULL,
    todate date DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "ComplaintRegisterId" bigint,
    name character varying,
    phone character varying,
    category character varying,
    complaint text,
    priority character varying,
    assigned_to character varying,
    status character varying,
    remarks text,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        c."ComplaintRegisterId",
        c.name,
        c.phone,
        c.category,
        c.complaint,
        c.priority,
        c.assigned_to,
        c.status,
        c.remarks,
        c."CreatedDate",
        c."CreatedUser",
        c."ModifiedDate",
        c."ModifiedUser",
        c."branchId"
    FROM public."tbl_FO_ComplaintRegister" c
    WHERE 
        (fromdate IS NULL OR c."CreatedDate"::date >= fromdate)
        AND (todate IS NULL OR c."CreatedDate"::date <= todate)

        -- ✅ user filter
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar)

    ORDER BY c."ComplaintRegisterId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_conduct_certificate;

CREATE OR REPLACE FUNCTION public.get_all_conduct_certificate(p_branchid integer DEFAULT NULL::integer,userId integer DEFAULT NULL)
 RETURNS TABLE("CertificateId" bigint, "AccYear" character varying, "Admno" character varying, "IssueDate" date, "ConductDetails" character varying, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        c."CertificateId",
        c."AccYear",
        c."Admno",
        c."IssueDate",
        c."ConductDetails",
        c."branchId",
        c."CreatedDate",
        c."CreatedUser",
        c."ModifiedDate",
        c."ModifiedUser"
    FROM "tbl_ConductCertificate" c
    WHERE 
        (p_branchid IS NULL OR c."branchId" = p_branchid)
		AND (userId IS NULL OR c."CreatedUser" = userId::varchar)

    ORDER BY c."CertificateId" DESC;

END;
$function$;

DROP FUNCTION IF EXISTS public.fn_get_consession_type_by_branchid;

CREATE OR REPLACE FUNCTION public.fn_get_consession_type_by_branchid(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "ConsessionTypeId" bigint,
    "ConsessionType" text,
    "Percentage" numeric,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        ct."ConsessionTypeId",
        ct."ConsessionType",
        ct."Percentage",
        ct."branchId",
        ct."CreatedDate",
        ct."CreatedUser",
        ct."ModifiedDate",
        ct."ModifiedUser"
    FROM public."tbl_ConsessionType" ct
    WHERE 
        -- ✅ branch nullable
        (p_branchid IS NULL OR ct."branchId" = p_branchid)

        -- ✅ user filter
        AND (userId IS NULL OR ct."CreatedUser" = userId::varchar)

    ORDER BY ct."ConsessionTypeId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_contra_master_list;

CREATE OR REPLACE FUNCTION public.get_contra_master_list(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    limits integer,
    page integer,
    branchid integer,
    vouchercode character varying,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "contraMasterId" bigint,
    "voucherNo" character varying,
    "suffixPrefixId" integer,
    "contraNo" character varying,
    date timestamp without time zone,
    "ledgerId" integer,
    "ledgerName" character varying,
    type character varying,
    narration text,
    "totalAmount" numeric,
    "costCentreId" integer,
    "postedStatus" character varying,
    "postedBy" character varying,
    "postedDate" timestamp without time zone,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        cm."contraMasterId",
        cm."voucherNo",
        cm."suffixPrefixId",
        cm."contraNo",
        cm."date",
        cm."ledgerId",
        al."ledgerName",
        cm."type",
        cm."narration",
        cm."totalAmount",
        cm."costCentreId",
        cm."postedStatus",
        cm."postedBy",
        cm."postedDate",
        cm."branchId",
        cm."CreatedDate",
        cm."CreatedUser",
        cm."ModifiedDate",
        cm."ModifiedUser"
    FROM public."tbl_ContraMaster" cm
    LEFT JOIN public."tbl_AccountLedger" al 
        ON cm."ledgerId" = al."ledgerId"

    WHERE 
          cm."branchId" = branchId

        -- ✅ added user filter
        AND (userId IS NULL OR cm."CreatedUser" = userId::varchar)

    AND (
        (vouchercode IS NOT NULL AND TRIM(vouchercode) <> ''
            AND cm."contraNo" ILIKE '%' || vouchercode || '%')

        OR

        ((vouchercode IS NULL OR TRIM(vouchercode) = '')
            AND (fromDate IS NULL OR cm."date"::date >= fromDate::date)
            AND (toDate IS NULL OR cm."date"::date <= toDate::date))
    )

    ORDER BY cm."CreatedDate" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.contra_report_fill;

CREATE OR REPLACE FUNCTION public.contra_report_fill(
    p_fromdate timestamp without time zone,
    p_todate timestamp without time zone,
    p_ledgerid bigint,
    p_branchid bigint,
    p_detailed boolean,
    p_ledgername character varying,
    p_costcentreid bigint,
    p_condition character varying,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "contraMasterId" bigint,
    "SlNO" bigint,
    "Date" text,
    "VoucherNo" character varying,
    "Ledger" text,
    "FromLedger" text,
    "ToLedger" text,
    "Amount" numeric,
    "Narration" text,
    "DoneBy" text,
    "CostCentre" text
)
LANGUAGE plpgsql
AS $function$
DECLARE
    v_noOfDecimalPlace INT := 2;
BEGIN

/* ================= SUMMARY ================= */
IF NOT p_detailed THEN
    RETURN QUERY
    SELECT
        A."contraMasterId",
        ROW_NUMBER() OVER (ORDER BY A."date" DESC, A."contraMasterId" DESC)::BIGINT,
        TO_CHAR(A."date", 'DD-Mon-YYYY')::TEXT,
        A."voucherNo"::varchar,
        B."ledgerName"::TEXT,
        NULL::TEXT,
        NULL::TEXT,
        ROUND(SUM(C."amount"), v_noOfDecimalPlace),
        A."narration"::TEXT,
        COALESCE(E."name", 'System')::TEXT,
        NULL::TEXT
    FROM "tbl_ContraMaster" A
    LEFT JOIN "tbl_AccountLedger" B ON B."ledgerId" = A."ledgerId"
    JOIN  "tbl_ContraDetails" C ON C."contraMasterId" = A."contraMasterId"
    LEFT JOIN "tbl_User" E ON E."username" = A."CreatedUser"
    WHERE
        A."branchId" = p_branchid
        AND (userId IS NULL OR A."CreatedUser" = userId::varchar)  -- ✅ added
        AND A."date" >= p_fromdate
        AND A."date" <  p_todate + INTERVAL '1 day'
        AND (p_ledgerid     = 0 OR A."ledgerId"     = p_ledgerid)
        AND (p_costcentreid = 0 OR A."costCentreId" = p_costcentreid)
        AND (p_condition    = 'All' OR LOWER(TRIM(A."type")) = LOWER(TRIM(p_condition)))
    GROUP BY
        A."contraMasterId",
        A."date",
        A."voucherNo",
        B."ledgerName",
        A."narration",
        E."name"
    ORDER BY A."date" DESC, A."contraMasterId" DESC;

    RETURN;
END IF;

/* ================= DETAILED ================= */
RETURN QUERY
SELECT
    A."contraMasterId",
    ROW_NUMBER() OVER (ORDER BY A."date" DESC, A."contraMasterId" DESC)::BIGINT,
    TO_CHAR(A."date", 'DD-Mon-YYYY')::TEXT,
    A."voucherNo"::varchar,
    B."ledgerName"::TEXT,
    B."ledgerName"::TEXT,
    F."ledgerName"::TEXT,
    ROUND(C."amount", v_noOfDecimalPlace),
    A."narration"::TEXT,
    COALESCE(E."name", 'System')::TEXT,
    NULL::TEXT
FROM "tbl_ContraMaster" A
LEFT JOIN "tbl_AccountLedger" B ON B."ledgerId" = A."ledgerId"
JOIN  "tbl_ContraDetails" C ON C."contraMasterId" = A."contraMasterId"
LEFT JOIN "tbl_AccountLedger" F ON F."ledgerId" = C."ledgerId"
LEFT JOIN "tbl_User" E ON E."username" = A."CreatedUser"
WHERE
    A."branchId" = p_branchid
    AND (userId IS NULL OR A."CreatedUser" = userId::varchar)  -- ✅ added
    AND A."date" >= p_fromdate
    AND A."date" <  p_todate + INTERVAL '1 day'
    AND (p_ledgerid     = 0 OR A."ledgerId"     = p_ledgerid)
    AND (p_costcentreid = 0 OR A."costCentreId" = p_costcentreid)
    AND (p_condition    = 'All' OR LOWER(TRIM(A."type")) = LOWER(TRIM(p_condition)))
    AND (p_ledgername   IS NULL OR p_ledgername = '' OR F."ledgerName" ILIKE p_ledgername || '%')
ORDER BY A."date" DESC, A."contraMasterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_couriers_register;

CREATE OR REPLACE FUNCTION public.get_all_couriers_register(
    p_branchid integer DEFAULT NULL::integer,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "couriersRegisterId" bigint,
    sender_name character varying,
    courier_company character varying,
    tracking_number character varying,
    received_date date,
    received_by character varying,
    delivered_to character varying,
    status character varying,
    remarks text,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        t."couriersRegisterId",
        t.sender_name,
        t.courier_company,
        t.tracking_number,
        t.received_date,
        t.received_by,
        t.delivered_to,
        t.status,
        t.remarks,
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser",
        t."branchId"
    FROM public."tbl_FO_couriersRegister" t
    WHERE 
        (p_branchId IS NULL OR t."branchId" = p_branchId)
        AND (userId IS NULL OR t."CreatedUser" = userId::varchar)  -- ✅ added
    ORDER BY t."couriersRegisterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.couriers_register_report;

CREATE OR REPLACE FUNCTION public.couriers_register_report(
    fromdate date DEFAULT NULL::date,
    todate date DEFAULT NULL::date,
    userId integer DEFAULT NULL
)
RETURNS SETOF "tbl_FO_couriersRegister"
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT *
    FROM public."tbl_FO_couriersRegister" c
    WHERE 
        (fromDate IS NULL OR c.received_date >= fromDate)
        AND (toDate IS NULL OR c.received_date <= toDate)

        -- ✅ added user filter
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar)

    ORDER BY c."couriersRegisterId" DESC;
END;
$function$;

DROP FUNCTION IF EXISTS public.get_all_currentstatus;

CREATE OR REPLACE FUNCTION public.get_all_currentstatus(
    p_branchid integer DEFAULT NULL::integer,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "CSId" numeric,
    "AccYear" character varying,
    "Admno" character varying,
    "StandardId" numeric,
    "StandardName" character varying,
    "DivisionId" numeric,
    "DivisionName" character varying,
    "UpdateStatus" boolean,
    "UpdateDate" date,
    "AdmissionStatus" boolean,
    "ActiveStatus" character varying,
    "ConsessionTypeId" numeric,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$

SELECT
    cs."CSId",
    cs."AccYear",
    cs."Admno",
    cs."StandardId",
    st."StandardWord" AS "StandardName",
    cs."DivisionId",
    d."Division" AS "DivisionName",
    cs."UpdateStatus",
    cs."UpdateDate",
    cs."AdmissionStatus",
    cs."ActiveStatus",
    cs."ConsessionTypeId",
    cs."branchId",
    cs."CreatedDate",
    cs."CreatedUser",
    cs."ModifiedDate",
    cs."ModifiedUser"

FROM public."tbl_CurrentStatus" cs

LEFT JOIN public."tbl_Standard" st
    ON cs."StandardId" = st."StandardId"

LEFT JOIN public."tbl_Division" d
    ON cs."DivisionId" = d."DivisionId"

WHERE 
    (p_branchid IS NULL OR cs."branchId" = p_branchid)
    AND (userId IS NULL OR cs."CreatedUser" = userId::varchar)  -- ✅ added

ORDER BY 
    cs."AccYear",
    cs."StandardId",
    cs."DivisionId";

$function$;


DROP FUNCTION IF EXISTS public.get_all_designation;

CREATE OR REPLACE FUNCTION public.get_all_designation(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "designationId" integer,
    "designationName" character varying,
    "leaveDays" integer,
    "advancePercentage" numeric,
    narration text,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        d."designationId",
        d."designationName",
        d."leaveDays",
        d."advancePercentage",
        d.narration,
        d."branchId",
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser"
    FROM public."tbl_Designation" d
    WHERE 
        (p_branchid IS NULL OR d."branchId" = p_branchid)
        AND (userId IS NULL OR d."CreatedUser" = userId::varchar)  -- ✅ added
    ORDER BY d."designationId";
END;
$function$;

DROP FUNCTION IF EXISTS public.get_all_dailylogs;

CREATE OR REPLACE FUNCTION public.get_all_dailylogs(
    p_branchid integer DEFAULT NULL::integer,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "DailyLogsId" bigint,
    log_date date,
    notes text,
    created_by character varying,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        d."DailyLogsId",
        d.log_date,
        d.notes,
        d.created_by,
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser",
        d."branchId"
    FROM public."tbl_FO_Dialylogs" d
    WHERE 
        (p_branchid IS NULL OR d."branchId" = p_branchid)
        AND (userId IS NULL OR d."CreatedUser" = userId::varchar)  -- ✅ added

    ORDER BY d."DailyLogsId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.dailylogs_report;

CREATE OR REPLACE FUNCTION public.dailylogs_report(
    fromdate date DEFAULT NULL::date,
    todate date DEFAULT NULL::date,
    userId integer DEFAULT NULL
)
RETURNS SETOF "tbl_FO_Dialylogs"
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT *
    FROM public."tbl_FO_Dialylogs" c
    WHERE 
        (fromDate IS NULL OR c.log_date >= fromDate)
        AND (toDate IS NULL OR c.log_date <= toDate)

        -- ✅ added user filter
        AND (userId IS NULL OR c."CreatedUser" = userId::varchar)

    ORDER BY c.log_date DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_districts;

CREATE OR REPLACE FUNCTION public.get_all_districts(
    branchid integer DEFAULT NULL::integer,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "DistrictId" numeric,
    "District" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        d."DistrictId",
        d."District",
        d."branchId",
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser"
    FROM public."tbl_District" d
    WHERE 
        (branchid IS NULL OR d."branchId" = branchid)
        AND (userId IS NULL OR d."CreatedUser" = userId::varchar)  -- ✅ added
    ORDER BY d."DistrictId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_division;

CREATE OR REPLACE FUNCTION public.get_all_division(
    branchid integer DEFAULT NULL::integer,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "DivisionId" numeric,
    "Division" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        d."DivisionId",
        d."Division",
        d."branchId",
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser"
    FROM public."tbl_Division" d
    WHERE 
        (branchid IS NULL OR d."branchId" = branchid)
        AND (userId IS NULL OR d."CreatedUser" = userId::varchar)  -- ✅ added
    ORDER BY d."DivisionId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_employeecategory;

CREATE OR REPLACE FUNCTION public.get_all_employeecategory(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "EmployeeCategoryId" character varying,
    "EmployeeCategory" character varying,
    "Narration" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        ec."EmployeeCategoryId",
        ec."EmployeeCategory",
        ec."Narration",
        ec."branchId",
        ec."CreatedDate",
        ec."CreatedUser",
        ec."ModifiedDate",
        ec."ModifiedUser"
    FROM public."tbl_EmployeeCategory" ec
    WHERE 
        (p_branchid IS NULL OR ec."branchId" = p_branchid)
        AND (userId IS NULL OR ec."CreatedUser" = userId::varchar)  -- ✅ added
    ORDER BY ec."EmployeeCategory";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_employees;

CREATE OR REPLACE FUNCTION public.get_employees(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "employeeId" bigint,
    "employeeName" character varying,
    "designationId" character varying,
    dob date,
    "maritalStatus" character varying,
    gender character varying,
    qualification character varying,
    address character varying,
    "phoneNo" character varying,
    "mobileNo" character varying,
    email character varying,
    "joiningDate" date,
    "terminationDate" date,
    active boolean,
    narration character varying,
    "bloodGroup" character varying,
    "employeeCode" character varying,
    "voucherNo" character varying,
    "suffixPrefixId" character varying,
    "EmployeeCategoryId" character varying,
    "Guardian" character varying,
    "Relation" character varying,
    "Remark" character varying,
    "BankName" character varying,
    "BranchName" character varying,
    "AccountNo" character varying,
    "IFSCCode" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "Iqamanumber" character varying,
    "Iqamavalidity" date,
    "Passportno" character varying,
    "Passportvalidity" date,
    qualifications text,
    "empPhoto" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        e."employeeId",
        e."employeeName",
        e."designationId",
        e.dob,
        e."maritalStatus",
        e.gender,
        e.qualification,
        e.address,
        e."phoneNo",
        e."mobileNo",
        e.email,
        e."joiningDate",
        e."terminationDate",
        e.active,
        e.narration,
        e."bloodGroup",
        e."employeeCode",
        e."voucherNo",
        e."suffixPrefixId",
        e."EmployeeCategoryId",
        e."Guardian",
        e."Relation",
        e."Remark",
        e."BankName",
        e."BranchName",
        e."AccountNo",
        e."IFSCCode",
        e."branchId",
        e."CreatedDate",
        e."CreatedUser",
        e."ModifiedDate",
        e."ModifiedUser",
        e."Iqamanumber",
        e."Iqamavalidity",
        e."Passportno",
        e."Passportvalidity",
        e."qualifications",
        e."empPhoto"
    FROM public."tbl_Employee" e
    WHERE 
        (p_branchid IS NULL OR e."branchId" = p_branchid)
        AND (userId IS NULL OR e."CreatedUser" = userId::varchar)
    ORDER BY e."employeeId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_examgradeplan_bybranchid;

CREATE OR REPLACE FUNCTION public.get_all_examgradeplan_bybranchid(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "GradePlanId" numeric,
    "GradePlanName" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp with time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        gp."GradePlanId",
        gp."GradePlanName",
        gp."Status",
        gp."branchId",
        gp."CreatedDate",
        gp."CreatedUser",
        gp."ModifiedDate",
        gp."ModifiedUser"
    FROM public."tbl_ExamGradePlan" gp
    WHERE 
        (p_branchid IS NULL OR gp."branchId" = p_branchid)
        AND (userId IS NULL OR gp."CreatedUser" = userId::varchar)
    ORDER BY gp."GradePlanName";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_exam_grade_settings;

CREATE OR REPLACE FUNCTION public.get_all_exam_grade_settings(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "GradeSettingId" numeric,
    "GradeSettingName" character varying,
    "Description" character varying,
    "GradePlanId" numeric,
    "GradePlanName" character varying,
    "GradePoint" numeric,
    "PercentageMin" numeric,
    "PercentageMax" numeric,
    "Result" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        t."GradeSettingId",
        t."GradeSettingName",
        t."Description",
        t."GradePlanId",
        p."GradePlanName",
        t."GradePoint",
        t."PercentageMin",
        t."PercentageMax",
        t."Result",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_ExamGradeSettings" t
    JOIN public."tbl_ExamGradePlan" p
        ON t."GradePlanId" = p."GradePlanId"
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (userId IS NULL OR t."CreatedUser" = userId::varchar)
    ORDER BY t."GradeSettingId" ASC;

END;
$function$;




DROP FUNCTION IF EXISTS public.get_exam_mark_entry_by_branch;

CREATE OR REPLACE FUNCTION public.get_exam_mark_entry_by_branch(
    p_branchid integer DEFAULT NULL,
    userId integer DEFAULT NULL
)
RETURNS TABLE(
    "MarkEntryId" numeric,
    "employeeId" integer,
    "AccYear" character varying,
    "ExamTermId" numeric,
    "ExamTypeId" numeric,
    "StandardId" numeric,
    "DivisionId" numeric,
    "SubjectId" numeric,
    "GradePlanId" numeric,
    "MaxTE" numeric,
    "MaxCE" numeric,
    "ExamDate" timestamp without time zone,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "Details" json
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        m."MarkEntryId",
        m."employeeId",
        m."AccYear",
        m."ExamTermId",
        m."ExamTypeId",
        m."StandardId",
        m."DivisionId",
        m."SubjectId",
        m."GradePlanId",
        m."MaxTE",
        m."MaxCE",
        m."ExamDate",
        m."Status",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        COALESCE(
            (
                SELECT json_agg(d)
                FROM public."tbl_ExamMarkEntryDetails" d
                WHERE d."MarkEntryId" = m."MarkEntryId"
            ),
            '[]'::json
        ) AS "Details"
    FROM public."tbl_ExamMarkEntryMaster" m
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (userId IS NULL OR m."CreatedUser" = userId::varchar)
    ORDER BY m."MarkEntryId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_student_exam_marks;

CREATE OR REPLACE FUNCTION public.get_student_exam_marks(
    p_admno character varying,
    p_accyear character varying,
    p_standard numeric,
    p_division numeric,
    p_examterm numeric,
    p_examtype numeric,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    markentryid numeric,
    employeeid integer,
    accyear character varying,
    examtermid numeric,
    examtypeid numeric,
    standardid numeric,
    divisionid numeric,
    subjectid numeric,
    subjectname character varying,
    shortname character varying,
    gradeplanid numeric,
    maxte character varying,
    maxce character varying,
    examdate timestamp without time zone,
    statusmaster boolean,
    admnoout character varying,
    te character varying,
    ce character varying,
    grade character varying,
    absent character varying,
    statusdetail boolean,
    narration character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        m."MarkEntryId",
        m."employeeId",
        m."AccYear",
        m."ExamTermId",
        m."ExamTypeId",
        m."StandardId",
        m."DivisionId",
        m."SubjectId",
        s."SubjectName",
        s."ShortName",
        m."GradePlanId",
        d."TE",
        d."CE",
        m."ExamDate",
        m."Status" AS StatusMaster,
        d."Admno" AS AdmnoOut,
        d."TE",
        d."CE",
        d."GRADE" AS Grade,
        d."Absent",
        d."Status" AS StatusDetail,
        d."Narration"

    FROM public."tbl_ExamMarkEntryMaster" m

    JOIN public."tbl_ExamMarkEntryDetails" d
        ON m."MarkEntryId" = d."MarkEntryId"

    LEFT JOIN public."tbl_Subject" s
        ON m."SubjectId" = s."SubjectId"

    WHERE d."Admno" = p_admno
      AND m."AccYear" = p_accyear
      AND m."StandardId" = p_standard
      AND m."DivisionId" = p_division
      AND m."ExamTermId" = p_examterm
      AND m."ExamTypeId" = p_examtype

      -- ✅ USER FILTER
      AND (p_userid IS NULL OR m."CreatedUser" = p_userid::varchar)

    ORDER BY 
        m."AccYear",
        m."StandardId",
        m."DivisionId",
        s."SubjectName";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_classwise_subject_marks;

CREATE OR REPLACE FUNCTION public.get_classwise_subject_marks(
    p_accyear character varying,
    p_standard numeric,
    p_division numeric,
    p_examterm numeric,
    p_examtype numeric,
    p_subject numeric,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    admno character varying,
    subjectid numeric,
    subjectname character varying,
    te character varying,
    ce character varying,
    grade character varying,
    absent character varying,
    examdate timestamp without time zone,
    statusmaster boolean,
    statusdetail boolean,
    narration character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        d."Admno",
        m."SubjectId",
        s."SubjectName",
        d."TE",
        d."CE",
        d."GRADE",
        d."Absent",
        m."ExamDate",
        m."Status",
        d."Status",
        d."Narration"

    FROM "tbl_ExamMarkEntryMaster" m
    JOIN "tbl_ExamMarkEntryDetails" d
        ON m."MarkEntryId" = d."MarkEntryId"
    LEFT JOIN "tbl_Subject" s
        ON s."SubjectId" = m."SubjectId"

    WHERE m."AccYear" = p_accyear
      AND m."StandardId" = p_standard
      AND m."DivisionId" = p_division
      AND m."ExamTermId" = p_examterm
      AND m."ExamTypeId" = p_examtype
      AND m."SubjectId" = p_subject

      -- ✅ USER FILTER
      AND (p_userid IS NULL OR m."CreatedUser" = p_userid::varchar)

    ORDER BY
        m."AccYear",
        m."StandardId",
        m."DivisionId",
        d."Admno";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_typewise_marks;

CREATE OR REPLACE FUNCTION public.get_typewise_marks(
    p_accyear character varying,
    p_standard numeric,
    p_division numeric,
    p_examterm numeric,
    p_examtype numeric,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    admno character varying,
    studentname character varying,
    subjectid numeric,
    subjectname character varying,
    te character varying,
    ce character varying,
    grade character varying,
    absent character varying,
    examdate timestamp without time zone
)
LANGUAGE plpgsql
AS $function$
BEGIN
RETURN QUERY

SELECT
    a."Admno",
    a."Name",
    s."SubjectId",
    s."SubjectName",
    d."TE",
    d."CE",
    d."GRADE",
    d."Absent",
    m."ExamDate"

FROM "tbl_StudentAdmission" a

CROSS JOIN "tbl_Subject" s

LEFT JOIN "tbl_ExamMarkEntryMaster" m
    ON m."SubjectId" = s."SubjectId"
    AND m."AccYear" = p_accyear
    AND m."StandardId" = p_standard
    AND m."DivisionId" = p_division
    AND m."ExamTermId" = p_examterm
    AND m."ExamTypeId" = p_examtype

    -- ✅ USER FILTER (inside join to preserve LEFT JOIN behavior)
    AND (p_userid IS NULL OR m."CreatedUser" = p_userid::varchar)

LEFT JOIN "tbl_ExamMarkEntryDetails" d
    ON d."MarkEntryId" = m."MarkEntryId"
    AND d."Admno" = a."Admno"

WHERE a."AccYear" = p_accyear
  AND a."StdIdonAdm" = p_standard
  AND a."DivIdonAdm" = p_division

ORDER BY 
    a."AccYear",
    a."StdIdonAdm",
    a."DivIdonAdm",
    a."Name",
    s."SubjectName";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_classwise_marklist_with_term;

CREATE OR REPLACE FUNCTION public.get_classwise_marklist_with_term(
    p_branchid integer,
    p_accyear character varying,
    p_standardid numeric,
    p_divisionid numeric,
    p_examtermid numeric,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    admno character varying,
    studentname character varying,
    gender character varying,
    examtypeid numeric,
    subjectid numeric,
    te numeric,
    ce numeric,
    grade character varying,
    absent character varying,
    status boolean,
    narration character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        d."Admno",
        a."Name" AS StudentName,
        a."Gender",
        m."ExamTypeId",
        m."SubjectId",
        CASE WHEN d."TE" ~ '^[0-9.]+$' THEN d."TE"::numeric ELSE NULL END AS TE,
        CASE WHEN d."CE" ~ '^[0-9.]+$' THEN d."CE"::numeric ELSE NULL END AS CE,
        d."GRADE" AS Grade,
        d."Absent",
        d."Status",
        d."Narration"

    FROM public."tbl_ExamMarkEntryMaster" m

    JOIN public."tbl_ExamMarkEntryDetails" d
        ON m."MarkEntryId" = d."MarkEntryId"

    LEFT JOIN public."tbl_StudentAdmission" a
        ON a."Admno" = d."Admno"
        AND a."AccYear" = m."AccYear"

    WHERE m."branchId" = p_branchid
      AND m."AccYear" = p_accyear
      AND (p_standardid IS NULL OR m."StandardId" = p_standardid)
      AND (p_divisionid IS NULL OR m."DivisionId" = p_divisionid)
      AND (p_examtermid IS NULL OR m."ExamTermId" = p_examtermid)

      -- ✅ USER FILTER
      AND (p_userid IS NULL OR m."CreatedUser" = p_userid::varchar)

    ORDER BY
        m."AccYear",
        m."StandardId",
        m."DivisionId",
        a."Gender",
        a."Name",
        m."SubjectId";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_exam_scholastic_activities;

CREATE OR REPLACE FUNCTION public.get_all_exam_scholastic_activities(
    p_branch_id integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "ScholasticActivitiesId" numeric,
    "OrderNo" numeric,
    "ScholasticActivities" character varying,
    "Part" character varying,
    "Weightage" numeric,
    "Status" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        t."ScholasticActivitiesId",
        t."OrderNo",
        t."ScholasticActivities",
        t."Part",
        t."Weightage",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_ExamScholasticActivities" t
    WHERE 
        (p_branch_id IS NULL OR t."branchId" = p_branch_id)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid::varchar)

    ORDER BY t."OrderNo";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_exam_scholastic_grade_entry;

CREATE OR REPLACE FUNCTION public.get_all_exam_scholastic_grade_entry(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "GradeEntryId" numeric,
    "AccYear" character varying,
    "ExamScholasticTermId" integer,
    "ExamScholasticTermName" character varying,
    "ScholasticActivitiesId" integer,
    "ScholasticActivities" character varying,
    "StandardId" integer,
    "DivisionId" integer,
    "Date" date,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        t."GradeEntryId",
        t."AccYear",
        t."ExamScholasticTermId",
        s."ExamScholasticTermName",
        t."ScholasticActivitiesId",
        a."ScholasticActivities",
        t."StandardId",
        t."DivisionId",
        t."Date",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifedUser"
    FROM public."tbl_ExamScholasticGradeEntry" t
    JOIN public."tbl_ExamScholasticTerms" s
        ON s."ExamScholasticTermId" = t."ExamScholasticTermId"
    JOIN public."tbl_ExamScholasticActivities" a
        ON a."ScholasticActivitiesId" = t."ScholasticActivitiesId"
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid::varchar)
    ORDER BY t."GradeEntryId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_exam_scholastic_terms;

CREATE OR REPLACE FUNCTION public.get_all_exam_scholastic_terms(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "ExamScholasticTermId" numeric,
    "ExamScholasticTermName" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        t."ExamScholasticTermId",
        t."ExamScholasticTermName",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_ExamScholasticTerms" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid::varchar)
    ORDER BY t."ExamScholasticTermId" DESC;
END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_examterm;

CREATE OR REPLACE FUNCTION public.get_all_examterm(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "ExamTermId" numeric,
    "ExamTermName" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        e."ExamTermId",
        e."ExamTermName",
        e."Status",
        e."branchId",
        e."CreatedDate",
        e."CreatedUser",
        e."ModifiedDate",
        e."ModifiedUser"
    FROM public."tbl_ExamTerm" e
    WHERE 
        (p_branchid IS NULL OR e."branchId" = p_branchid)
        AND (p_userid IS NULL OR e."CreatedUser" = p_userid::varchar)
    ORDER BY e."ExamTermId";
END;
$function$;

DROP FUNCTION IF EXISTS public.get_all_exam_type_by_branch;

CREATE OR REPLACE FUNCTION public.get_all_exam_type_by_branch(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "ExamTypeId" numeric,
    "OrderNo" numeric,
    "ExamTypeName" character varying,
    "Weightage" numeric,
    "Status" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        t."ExamTypeId",
        t."OrderNo",
        t."ExamTypeName",
        t."Weightage",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_ExamType" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid::varchar)
    ORDER BY t."OrderNo" ASC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_feedmaster;

CREATE OR REPLACE FUNCTION public.get_all_feedmaster(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "feedId" bigint,
    "feedText" character varying,
    "feedTarget" character varying,
    "StandardId" json,
    "userId" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "AccYear" integer,
    "Images" json
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        f."feedId",
        f."feedText",
        f."feedTarget",
        f."StandardId",
        f."userId",
        f."branchId",
        f."CreatedDate",
        f."CreatedUser",
        f."ModifiedDate",
        f."ModifiedUser",
        f."AccYear",
        COALESCE(
            (
                SELECT json_agg(ff."Image")
                FROM public."tbl_FeedMasterFiles" ff
                WHERE ff."feedId" = f."feedId"
                  AND ff."branchId" = f."branchId"
            ),
            '[]'::json
        ) AS "Images"
    FROM public."tbl_FeedMaster" f
    WHERE 
        (p_branchid IS NULL OR f."branchId" = p_branchid)
        AND (p_userid IS NULL OR f."CreatedUser" = p_userid::varchar)
    ORDER BY f."feedId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_feemonth;

CREATE OR REPLACE FUNCTION public.get_feemonth(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "FeeMonthId" numeric,
    "FeeMonth" character varying,
    "OrderNo" numeric,
    "BusMonth" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        f."FeeMonthId",
        f."FeeMonth",
        f."OrderNo",
        f."BusMonth",
        f."Status",
        f."branchId",
        f."CreatedDate",
        f."CreatedUser",
        f."ModifiedDate",
        f."ModifiedUser"
    FROM public."tbl_FeeMonth" f
    WHERE 
        (p_branchid IS NULL OR f."branchId" = p_branchid)
        AND (p_userid IS NULL OR f."CreatedUser" = p_userid::varchar)
    ORDER BY f."OrderNo";

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_fee_payment_cancel;

CREATE OR REPLACE FUNCTION public.get_all_fee_payment_cancel(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "FeeCancelId" numeric,
    "FeePaymentDetailsId" numeric,
    "AccYear" character varying,
    "AdmNo" character varying,
    "StandardId" numeric,
    "DivisionId" numeric,
    "FeeMonthId" numeric,
    "LedgerId" character varying,
    "FeeCancelDate" date,
    "Amount" numeric,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        t."FeeCancelId"::numeric,
        t."FeePaymentDetailsId"::numeric,
        t."AccYear",
        t."AdmNo",
        t."StandardId"::numeric,
        t."DivisionId"::numeric,
        t."FeeMonthId"::numeric,
        t."LedgerId"::varchar,
        t."FeeCancelDate"::date,
        t."Amount",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_FeePaymentCancel" t
    WHERE
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid::varchar)
    ORDER BY t."FeeCancelId" ASC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_feepaymentmaster;

CREATE OR REPLACE FUNCTION public.get_all_feepaymentmaster(
    p_branchid integer DEFAULT NULL,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "FeePaymentMasterId" numeric,
    "voucherNo" character varying,
    "InvoiceNo" character varying,
    "suffixPrefixId" character varying,
    "Date" date,
    "Admno" character varying,
    "AccYear" character varying,
    "LedgerId" character varying,
    "TotalAmount" numeric,
    "PaidAmount" numeric,
    "Balance" numeric,
    "Discount" numeric,
    "totalTax" numeric,
    "totalFloodCess" numeric,
    status boolean,
    "Narration" character varying,
    "FinancialYearId" character varying,
    "Canceled" boolean,
    "postedStatus" character varying,
    "PostedBy" character varying,
    "PostedDate" date,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifedDate" timestamp without time zone,
    "ModifedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        m."FeePaymentMasterId",
        m."voucherNo",
        m."InvoiceNo",
        m."suffixPrefixId",
        m."Date",
        m."Admno",
        m."AccYear",
        m."LedgerId",
        m."TotalAmount",
        m."PaidAmount",
        m."Balance",
        m."Discount",
        m."totalTax",
        m."totalFloodCess",
        m.status,
        m."Narration",
        m."FinancialYearId",
        m."Canceled",
        m."postedStatus",
        m."PostedBy",
        m."PostedDate",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifedDate",
        m."ModifedUser"
    FROM public."tbl_FeePaymentMaster" m
    WHERE
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid::varchar)
    ORDER BY m."FeePaymentMasterId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.fn_insert_fee_payment_cancel;

CREATE OR REPLACE FUNCTION public.fn_insert_fee_payment_cancel(
    p_feepaymentdetailsid integer,
    p_accyear text,
    p_admno text,
    p_standardid integer,
    p_divisionid integer,
    p_feemonthid integer,
    p_ledgerid integer,
    p_feecanceldate timestamp with time zone,
    p_amount numeric,
    p_status boolean,
    p_branchid integer,
    p_createduser text,
    p_userid integer DEFAULT NULL
)
RETURNS bigint
LANGUAGE plpgsql
AS $function$
DECLARE
    v_FeeCancelId bigint;
BEGIN

    INSERT INTO public."tbl_FeePaymentCancel" (
        "FeePaymentDetailsId",
        "AccYear",
        "AdmNo",
        "StandardId",
        "DivisionId",
        "FeeMonthId",
        "LedgerId",
        "FeeCancelDate",
        "Amount",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        "ModifiedDate",
        "ModifiedUser"
    )
    VALUES (
        p_FeePaymentDetailsId,
        p_AccYear,
        p_AdmNo,
        p_StandardId,
        p_DivisionId,
        p_FeeMonthId,
        p_LedgerId,
        p_FeeCancelDate::timestamp without time zone,
        p_Amount,
        p_Status,
        p_branchId,
        NOW(),
        p_CreatedUser,
        NOW(),
        p_CreatedUser
    )
    RETURNING "FeeCancelId" INTO v_FeeCancelId;

    RETURN v_FeeCancelId;

END;
$function$;


DROP FUNCTION IF EXISTS public.fn_get_fee_payment_cancel_by_branchid;

CREATE OR REPLACE FUNCTION public.fn_get_fee_payment_cancel_by_branchid(
    p_branchid integer,
    p_userid integer DEFAULT NULL
)
RETURNS TABLE(
    "FeeCancelId" bigint,
    "FeePaymentDetailsId" integer,
    "AccYear" character varying,
    "AdmNo" character varying,
    "StudentName" character varying,
    "StandardId" integer,
    "StandardName" character varying,
    "DivisionId" integer,
    "DivisionName" character varying,
    "FeeMonthId" integer,
    "FeeMonthName" character varying,
    "LedgerId" integer,
    "LedgerName" character varying,
    "FeeCancelDate" timestamp without time zone,
    "Amount" numeric,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        fpc."FeeCancelId",
        fpc."FeePaymentDetailsId",
        fpc."AccYear",
        fpc."AdmNo",
        sa."Name" AS "StudentName",
        fpc."StandardId",
        s."Standard" AS "StandardName",
        fpc."DivisionId",
        d."Division" AS "DivisionName",
        fpc."FeeMonthId",
        fm."FeeMonth" AS "FeeMonthName",
        fpc."LedgerId"::integer,
        al."ledgerName" AS "LedgerName",
        fpc."FeeCancelDate",
        fpc."Amount",
        fpc."Status",
        fpc."branchId",
        fpc."CreatedDate",
        fpc."CreatedUser",
        fpc."ModifiedDate",
        fpc."ModifiedUser"
    FROM public."tbl_FeePaymentCancel" fpc
    LEFT JOIN public."tbl_StudentAdmission" sa
        ON sa."Admno" = fpc."AdmNo"
       AND sa."branchId" = fpc."branchId"
    LEFT JOIN public."tbl_Standard" s
        ON s."StandardId"::integer = fpc."StandardId"
       AND s."branchId" = fpc."branchId"
    LEFT JOIN public."tbl_Division" d
        ON d."DivisionId"::integer = fpc."DivisionId"
       AND d."branchId" = fpc."branchId"
    LEFT JOIN public."tbl_FeeMonth" fm
        ON fm."FeeMonthId" = fpc."FeeMonthId"
    LEFT JOIN public."tbl_AccountLedger" al
        ON al."ledgerId" = fpc."LedgerId"::bigint
    WHERE 
        fpc."branchId" = p_branchid
        AND (p_userid IS NULL OR fpc."CreatedUser" = p_userid::varchar)
    ORDER BY fpc."FeeCancelId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.fn_delete_fee_payment_cancel;

CREATE OR REPLACE FUNCTION public.fn_delete_fee_payment_cancel(
    p_feecancelid bigint,
    p_userid integer
)
RETURNS boolean
LANGUAGE plpgsql
AS $function$
BEGIN

    UPDATE public."tbl_FeePaymentCancel"
    SET 
        "ModifiedUser" = p_userid::varchar,
        "ModifiedDate" = NOW()
    WHERE "FeeCancelId" = p_FeeCancelId;

    DELETE FROM public."tbl_FeePaymentCancel"
    WHERE "FeeCancelId" = p_FeeCancelId;

    IF FOUND THEN
        RETURN TRUE;
    ELSE
        RETURN FALSE;
    END IF;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_feesetting;

CREATE OR REPLACE FUNCTION public.get_all_feesetting(
    p_branchid text DEFAULT NULL::text,
    p_accyear character varying DEFAULT NULL::character varying,
    p_class numeric DEFAULT NULL::numeric,
    p_feemonth numeric DEFAULT NULL::numeric,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "FeeSettingId" numeric,
    "AccYear" character varying,
    "LedgerId" character varying,
    "StandardId" numeric,
    "FeeMonthId" numeric,
    "Amount" numeric,
    "StartingDate" date,
    "DueDate" date,
    "Refundable" boolean,
    "NewAdmission" character varying,
    "Consession" boolean,
    "Status" boolean,
    "taxId" character varying,
    "taxType" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "ledgerName" character varying,
    "Standard" character varying,
    "FeeMonth" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        f."FeeSettingId",
        f."AccYear",
        f."LedgerId",
        f."StandardId",
        f."FeeMonthId",
        f."Amount",
        f."StartingDate",
        f."DueDate",
        f."Refundable",
        f."NewAdmission",
        f."Consession",
        f."Status",
        f."taxId",
        f."taxType",
        f."branchId",
        f."CreatedDate",
        f."CreatedUser",
        f."ModifiedDate",
        f."ModifiedUser",
        l."ledgerName",
        s."Standard",
        m."FeeMonth"
    FROM public."tbl_FeeSetting" f
    LEFT JOIN public."tbl_AccountLedger" l 
        ON l."ledgerId" = f."LedgerId"::BIGINT
    LEFT JOIN public."tbl_Standard" s 
        ON s."StandardId" = f."StandardId"
    LEFT JOIN public."tbl_FeeMonth" m 
        ON m."FeeMonthId" = f."FeeMonthId"
    WHERE 
        (p_branchid IS NULL OR f."branchId" = p_branchid::INTEGER)
        AND (p_accyear IS NULL OR f."AccYear" = p_accyear)
        AND (p_class IS NULL OR f."StandardId" = p_class::numeric)
        AND (p_feemonth IS NULL OR f."FeeMonthId" = p_feemonth::numeric)
        AND (p_userid IS NULL OR f."CreatedUser" = p_userid)

    ORDER BY f."FeeSettingId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_feesettingstudent;

CREATE OR REPLACE FUNCTION public.get_all_feesettingstudent(
    p_branchid integer DEFAULT NULL::integer,
    p_accyear character varying DEFAULT NULL::character varying,
    p_fromdate date DEFAULT NULL::date,
    p_todate date DEFAULT NULL::date,
    p_admno character varying DEFAULT NULL::character varying,
    p_standardid numeric DEFAULT NULL::numeric,
    p_divisionid numeric DEFAULT NULL::numeric,
    p_name character varying DEFAULT NULL::character varying,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "StudentFeeSettingId" numeric,
    "AccYear" character varying,
    "Date" date,
    "Admno" character varying,
    "FeeMonthId" numeric,
    "LedgerId" character varying,
    "Narration" character varying,
    "Amount" numeric,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    taxtype character varying,
    "taxId" integer,
    "Name" character varying,
    "StandardId" numeric,
    "DivisionId" numeric
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        t."StudentFeeSettingId",
        t."AccYear",
        t."Date",
        t."Admno",
        t."FeeMonthId",
        t."LedgerId",
        t."Narration",
        t."Amount",
        t."Status",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser",
        t."taxtype",
        t."taxId",
        A."Name",
        C."StandardId",
        C."DivisionId"

    FROM public."tbl_FeeSettingStudent" t

    LEFT JOIN "tbl_StudentAdmission" A 
        ON A."Admno" = t."Admno"

    LEFT JOIN "tbl_CurrentStatus" C 
        ON C."Admno" = t."Admno"
        AND C."AccYear" = t."AccYear"

    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_accyear IS NULL OR t."AccYear" = p_accyear)
        AND (p_admno IS NULL OR t."Admno" = p_admno)
        AND (p_standardid IS NULL OR C."StandardId" = p_standardid)
        AND (p_divisionid IS NULL OR C."DivisionId" = p_divisionid)
        AND (p_name IS NULL OR A."Name" ILIKE '%' || p_name || '%')

        -- date filter
        AND t."Date" >= COALESCE(p_fromdate, t."Date")
        AND t."Date" <= COALESCE(p_todate, t."Date")

        -- ✅ USER FILTER ADDED
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid)

    ORDER BY t."Date" DESC;

END;
$function$;

DROP FUNCTION IF EXISTS public.get_general_reminders_by_branch;

CREATE OR REPLACE FUNCTION public.get_general_reminders_by_branch(
    p_branchid integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    id bigint,
    title character varying,
    description text,
    start_date timestamp without time zone,
    start_time time without time zone,
    end_date timestamp without time zone,
    end_time time without time zone,
    all_day boolean,
    recurrence character varying,
    reminder_before integer,
    priority character varying,
    status character varying,
    "userId" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        r.id,
        r.title,
        r.description,
        r.start_date,
        r.start_time,
        r.end_date,
        r.end_time,
        r.all_day,
        r.recurrence,
        r.reminder_before,
        r.priority,
        r.status,
        r."userId",
        r."branchId",
        r."CreatedDate",
        r."CreatedUser",
        r."ModifiedDate",
        r."ModifiedUser"
    FROM public."tbl_generalReminders" r
    WHERE 
        r."branchId" = p_branchId
        AND (p_userid IS NULL OR r."userId" = p_userid)

    ORDER BY r.start_date ASC, r.start_time ASC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_journal_master_list;

CREATE OR REPLACE FUNCTION public.get_journal_master_list(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    limits integer,
    page integer,
    branchid integer,
    vouchercode character varying,
    userId character varying
)
RETURNS TABLE(
    "JournalMasterId" bigint,
    "voucherNo" character varying,
    "suffixPrefixId" integer,
    "JournalNo" character varying,
    date timestamp without time zone,
    narration text,
    "totalAmount" numeric,
    "costCentreId" integer,
    "ReferenceNo" character varying,
    "ReferenceDate" timestamp without time zone,
    "postedStatus" character varying,
    "postedBy" character varying,
    "postedDate" timestamp without time zone,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        jm."JournalMasterId",
        jm."voucherNo",
        jm."suffixPrefixId",
        jm."JournalNo",
        jm.date,
        jm.narration,
        jm."totalAmount",
        jm."costCentreId",
        jm."ReferenceNo",
        jm."ReferenceDate",
        jm."postedStatus",
        jm."postedBy",
        jm."postedDate",
        jm."branchId",
        jm."CreatedDate",
        jm."CreatedUser",
        jm."ModifiedDate",
        jm."ModifiedUser"
    FROM public."tbl_JournalMaster" jm
    WHERE 
        jm."branchId" = branchid

        -- ✅ User filter (CreatedUser)
        AND (userId IS NULL OR jm."CreatedUser" = userId::varchar)

        -- ✅ Voucher / Date filter
        AND (
            (vouchercode IS NOT NULL AND TRIM(vouchercode) <> ''
                AND jm."JournalNo" ILIKE '%' || vouchercode || '%')
            OR
            ((vouchercode IS NULL OR TRIM(vouchercode) = '')
                AND (fromdate IS NULL OR jm."date"::date >= fromdate::date)
                AND (todate IS NULL OR jm."date"::date <= todate::date))
        )

    ORDER BY jm."CreatedDate" DESC

    -- ✅ Pagination
    LIMIT limits
    OFFSET (page - 1) * limits;
END;
$function$;


DROP FUNCTION IF EXISTS public.journal_report_fill;

CREATE OR REPLACE FUNCTION public.journal_report_fill(
    p_from_date timestamp without time zone,
    p_to_date timestamp without time zone,
    p_branch_id integer,
    p_costcentre_id integer,
    p_ledger_id integer,
    p_detailed boolean,
    p_userid character varying
)
RETURNS TABLE(
    "JournalMasterId" bigint,
    "SlNo" bigint,
    "Date" text,
    "VoucherNo" text,
    "Ledger" text,
    "DrAmount" numeric,
    "CrAmount" numeric,
    "Amount" numeric,
    "Narration" text,
    "DoneBy" text,
    "CostCentre" text
)
LANGUAGE plpgsql
AS $function$
DECLARE
    v_no_of_decimal INTEGER := 2;
BEGIN

RETURN QUERY
WITH filtered_journal AS (
    SELECT
        A."JournalMasterId",
        A."JournalNo",
        A."date",
        A."narration",
        A."CreatedUser",
        A."branchId",
        A."costCentreId",
        A."postedStatus",
        C."ledgerId"    AS detailLedgerId,
        C."debit",
        C."credit",
        C."exchangeRate"
    FROM "tbl_JournalMaster" A
    INNER JOIN "tbl_JournalDetails" C
        ON A."JournalMasterId" = C."JournalMasterId"
    WHERE
        A."branchId" = p_branch_id

        -- ✅ User filter added here
        AND (p_userid IS NULL OR A."CreatedUser" = p_userid::varchar)

        AND A."date" >= p_from_date
        AND A."date" <  p_to_date + INTERVAL '1 day'
        AND (p_costcentre_id = 0 OR A."costCentreId" = p_costcentre_id)
        AND (p_ledger_id     = 0 OR C."ledgerId"     = p_ledger_id)
)

SELECT
    f."JournalMasterId",
    ROW_NUMBER() OVER (
        ORDER BY f."date" DESC, f."JournalMasterId" DESC
    )::BIGINT,
    TO_CHAR(f."date", 'DD-Mon-YYYY')::TEXT,
    f."JournalNo"::TEXT,
    L."ledgerName"::TEXT,
    ROUND(
        COALESCE(f."debit", 0)
        / COALESCE(NULLIF(f."exchangeRate", 0), 1),
        v_no_of_decimal
    ),
    ROUND(
        COALESCE(f."credit", 0)
        / COALESCE(NULLIF(f."exchangeRate", 0), 1),
        v_no_of_decimal
    ),
    ROUND(
        (COALESCE(f."debit", 0) - COALESCE(f."credit", 0))
        / COALESCE(NULLIF(f."exchangeRate", 0), 1),
        v_no_of_decimal
    ),
    f."narration"::TEXT,
    COALESCE(E."name", 'System')::TEXT,
    NULL::TEXT
FROM filtered_journal f
LEFT JOIN "tbl_AccountLedger" L ON L."ledgerId" = f.detailLedgerId
LEFT JOIN "tbl_User" E ON E."username" = f."CreatedUser"
ORDER BY f."date" DESC, f."JournalMasterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_languages;

CREATE OR REPLACE FUNCTION public.get_all_languages(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "LanguageId" numeric,
    "Language" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$
    SELECT *
    FROM public."tbl_Language" l
    WHERE 
        (p_branchid IS NULL OR l."branchId" = p_branchid)
        AND (p_userid IS NULL OR l."CreatedUser" = p_userid)
    ORDER BY l."LanguageId";
$function$;



DROP FUNCTION IF EXISTS public.get_all_madrassa_division;

CREATE OR REPLACE FUNCTION public.get_all_madrassa_division(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "DivisionId" numeric,
    "Division" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        m."DivisionId",
        m."Division",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser"
    FROM public."tbl_MadrassaDivision" m
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid)
    ORDER BY m."DivisionId";
END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_madrassa_standard;

CREATE OR REPLACE FUNCTION public.get_all_madrassa_standard(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "StandardId" numeric,
    "Standard" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        m."StandardId",
        m."Standard",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser"
    FROM public."tbl_MadrassaStandard" m
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid)
    ORDER BY m."StandardId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_materials;

CREATE OR REPLACE FUNCTION public.get_all_materials(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "materialId" bigint,
    "StaffId" integer,
    "employeeName" character varying,
    "AccYear" integer,
    "StandardId" integer,
    "Standard" character varying,
    "DivisionId" integer,
    "Division" character varying,
    "SubjectId" integer,
    "SubjectName" character varying,
    "Material" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "documentName" character varying,
    notes text,
    link character varying,
    favorite boolean
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        m."materialId",
        m."StaffId",
        e."employeeName",
        m."AccYear",
        m."StandardId",
        s."Standard",
        m."DivisionId",
        d."Division",
        m."SubjectId",
        b."SubjectName",
        m."Material",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser",
        m."documentName",
        m."notes",
        m."link",
        m."favorite"
    FROM public."tbl_Material" m
    JOIN public."tbl_Employee" e ON e."employeeId" = m."StaffId"
    JOIN public."tbl_Standard" s ON s."StandardId" = m."StandardId"
    JOIN public."tbl_Division" d ON d."DivisionId" = m."DivisionId"
    JOIN public."tbl_Subject" b ON b."SubjectId" = m."SubjectId"
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid)
    ORDER BY m."materialId" DESC;
END;
$function$;

DROP FUNCTION IF EXISTS public.get_material_classwise;

CREATE OR REPLACE FUNCTION public.get_material_classwise(
    p_branchid integer,
    p_accyear character varying,
    p_standardid integer,
    p_divisionid integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "materialId" bigint,
    "StaffId" integer,
    "AccYear" integer,
    "AccYearName" character varying,
    "StandardId" integer,
    "DivisionId" integer,
    "SubjectId" integer,
    "Material" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "documentName" character varying,
    notes text,
    link character varying,
    favorite boolean
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        m."materialId",
        m."StaffId",
        m."AccYear",
        a."AccYear" AS "AccYearName",
        m."StandardId",
        m."DivisionId",
        m."SubjectId",
        m."Material",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser",
        m."documentName",
        m."notes",
        m."link",
        m."favorite"
    FROM public."tbl_Material" m
    JOIN public."tbl_AccYear" a
        ON a."AccYearId" = m."AccYear"

    WHERE m."branchId"   = p_branchId
      AND a."AccYear"    = p_accYear
      AND m."StandardId" = p_standardId
      AND m."DivisionId" = p_divisionId

      -- ✅ User filter added
      AND (p_userid IS NULL OR m."CreatedUser" = p_userid)

    ORDER BY m."materialId" DESC;
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_nationalities;

CREATE OR REPLACE FUNCTION public.get_all_nationalities(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "NationalityId" numeric,
    "Nationality" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        n."NationalityId",
        n."Nationality",
        n."branchId",
        n."CreatedDate",
        n."CreatedUser",
        n."ModifiedDate",
        n."ModifiedUser"
    FROM public."tbl_Nationality" n
    WHERE 
        (p_branchid IS NULL OR n."branchId" = p_branchid)
        AND (p_userid IS NULL OR n."CreatedUser" = p_userid)
    ORDER BY n."NationalityId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_payable_master;

CREATE OR REPLACE FUNCTION public.get_all_payable_master(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    limits integer,
    page integer,
    branchid integer,
    vouchercode character varying,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "PayableMasterId" bigint,
    "voucherNo" character varying,
    "suffixPrefixId" integer,
    "PayableNo" character varying,
    date timestamp without time zone,
    "ledgerId" integer,
    "PartyLedgerName" character varying,
    "partyName" character varying,
    "partyAddress" text,
    "partyPhone" character varying,
    "partyVatNo" character varying,
    narration text,
    "totalTax" numeric,
    "totalAmount" numeric,
    "costCentreId" integer,
    "ReferenceNo" character varying,
    "ReferenceDate" timestamp without time zone,
    "paymentMode" character varying,
    "CashLedgerId" integer,
    "CashLedgerName" character varying,
    "CashRefNo" character varying,
    "CashAmount" numeric,
    "BankLedgerId" integer,
    "BankLedgerName" character varying,
    "BankRefNo" character varying,
    "BankAmount" numeric,
    "BillBalanceAmount" numeric,
    "taxType" character varying,
    "currencyConversionId" integer,
    "exchangeRate" numeric,
    "exchangeDate" timestamp without time zone,
    "employeeId" integer,
    "postedStatus" character varying,
    "postedBy" character varying,
    "postedDate" timestamp without time zone,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        pm."PayableMasterId",
        pm."voucherNo",
        pm."suffixPrefixId",
        pm."PayableNo",
        pm.date,
        pm."ledgerId",
        l."ledgerName" AS "PartyLedgerName",
        pm."partyName",
        pm."partyAddress",
        pm."partyPhone",
        pm."partyVatNo",
        pm.narration,
        pm."totalTax",
        pm."totalAmount",
        pm."costCentreId",
        pm."ReferenceNo",
        pm."ReferenceDate",
        pm."paymentMode",
        pm."CashLedgerId",
        cl."ledgerName" AS "CashLedgerName",
        pm."CashRefNo",
        pm."CashAmount",
        pm."BankLedgerId",
        bl."ledgerName" AS "BankLedgerName",
        pm."BankRefNo",
        pm."BankAmount",
        pm."BillBalanceAmount",
        pm."taxType",
        pm."currencyConversionId",
        pm."exchangeRate",
        pm."exchangeDate",
        pm."employeeId",
        pm."postedStatus",
        pm."postedBy",
        pm."postedDate",
        pm."branchId",
        pm."CreatedDate",
        pm."CreatedUser",
        pm."ModifiedDate",
        pm."ModifiedUser"
    FROM public."tbl_PayableMaster" pm
    LEFT JOIN public."tbl_AccountLedger" l ON pm."ledgerId" = l."ledgerId"
    LEFT JOIN public."tbl_AccountLedger" cl ON pm."CashLedgerId" = cl."ledgerId"
    LEFT JOIN public."tbl_AccountLedger" bl ON pm."BankLedgerId" = bl."ledgerId"

    WHERE 
        pm."branchId" = branchid

        -- ✅ USER FILTER ADDED
        AND (p_userid IS NULL OR pm."CreatedUser" = p_userid)

        AND (
            (vouchercode IS NOT NULL AND TRIM(vouchercode) <> ''
                AND pm."PayableNo" ILIKE '%' || vouchercode || '%')
            OR
            ((vouchercode IS NULL OR TRIM(vouchercode) = '')
                AND (fromdate IS NULL OR pm."date"::date >= fromdate::date)
                AND (todate IS NULL OR pm."date"::date <= todate::date))
        )

    ORDER BY pm."CreatedDate" DESC;

END;
$function$;

DROP FUNCTION IF EXISTS public.payable_voucher_report_fill;

CREATE OR REPLACE FUNCTION public.payable_voucher_report_fill(
    p_fromdate timestamp without time zone,
    p_todate timestamp without time zone,
    p_branchid integer,
    p_ledgerid character varying,
    p_costcentreid character varying,
    p_paymentmode character varying,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "PayableMasterId" bigint,
    "branchId" integer,
    "Sl NO" bigint,
    "Voucher Date" text,
    "Voucher No" character varying,
    "A/C Ledger" character varying,
    "Bill Amount" numeric,
    "Narration" text,
    "Paid Amount" numeric,
    "Balance" numeric,
    "Done By" character varying,
    "Cost Centre" character varying
)
LANGUAGE plpgsql
AS $function$
DECLARE
    v_noOfDecimalPlace INTEGER := 2;
BEGIN

RETURN QUERY
SELECT
    A."PayableMasterId",
    A."branchId",
    ROW_NUMBER() OVER (
        ORDER BY A."date" DESC, A."PayableMasterId" DESC
    )::BIGINT,
    TO_CHAR(A."date", 'DD-Mon-YYYY')::TEXT,
    A."voucherNo",
    COALESCE(B."ledgerName", '')::character varying,
    ROUND(
        COALESCE(A."totalAmount", 0) / COALESCE(NULLIF(A."exchangeRate", 0), 1),
        v_noOfDecimalPlace
    ),
    A."narration"::TEXT,

    /* ================= Paid Amount ================= */
    (
        COALESCE((
            SELECT SUM(PB."debit")
            FROM "tbl_Partybalance" PB
            WHERE PB."voucherType" = 'Payable Voucher'
              AND PB."voucherNo"::TEXT = A."voucherNo"
        ), 0)
        + COALESCE(A."CashAmount", 0)
        + COALESCE(A."BankAmount", 0)
    ),

    /* ================= Balance ================= */
    ROUND(
        COALESCE(A."totalAmount", 0) / COALESCE(NULLIF(A."exchangeRate", 0), 1),
        v_noOfDecimalPlace
    )
    -
    (
        COALESCE((
            SELECT SUM(PB."debit")
            FROM "tbl_Partybalance" PB
            WHERE PB."voucherType" = 'Payable Voucher'
              AND PB."voucherNo"::TEXT = A."voucherNo"
        ), 0)
        + COALESCE(A."CashAmount", 0)
        + COALESCE(A."BankAmount", 0)
    ),

    COALESCE(E."name", 'System')::character varying,
    NULL::character varying

FROM "tbl_PayableMaster" A
LEFT JOIN "tbl_AccountLedger" B ON B."ledgerId" = A."ledgerId"
LEFT JOIN "tbl_User" E ON E."username" = A."CreatedUser"

WHERE
    A."branchId" = p_branchid

    -- ✅ USER FILTER ADDED
    AND (p_userid IS NULL OR A."CreatedUser" = p_userid)

    AND A."date" >= p_fromdate
    AND A."date" <  p_todate + INTERVAL '1 day'
    AND (p_ledgerid     = 'All' OR A."ledgerId"     = p_ledgerid::INTEGER)
    AND (p_costcentreid = 'All' OR A."costCentreId" = p_costcentreid::INTEGER OR A."costCentreId" IS NULL)
    AND (p_paymentmode  = 'All' OR A."paymentMode"  = p_paymentmode OR A."paymentMode" IS NULL)

ORDER BY A."date" DESC, A."PayableMasterId" DESC;

END;
$function$;

DROP FUNCTION IF EXISTS public.get_all_payheads;

CREATE OR REPLACE FUNCTION public.get_all_payheads(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "payheadId" bigint,
    "payheadName" character varying,
    type character varying,
    narration character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        p."payheadId",
        p."payheadName",
        p.type,
        p.narration,
        p."branchId",
        p."CreatedDate",
        p."CreatedUser",
        p."ModifiedDate",
        p."ModifiedUser"
    FROM public."tbl_Payhead" p
    WHERE 
        (p_branchid IS NULL OR p."branchId" = p_branchid)
        AND (p_userid IS NULL OR p."CreatedUser" = p_userid)
    ORDER BY p."payheadId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_payment_voucher_master_list;

CREATE OR REPLACE FUNCTION public.get_payment_voucher_master_list(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    limits integer,
    page integer,
    branchid integer,
    vouchercode character varying,
    userId character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "paymentMasterId" bigint,
    "voucherNo" character varying,
    "suffixPrefixId" integer,
    "paymentNo" character varying,
    date timestamp without time zone,
    "ledgerId" integer,
    "ledgerName" character varying,
    narration text,
    "totalAmount" numeric,
    "costCentreId" integer,
    "ReferenceNo" character varying,
    "ReferenceDate" timestamp without time zone,
    "postedStatus" character varying,
    "postedBy" character varying,
    "postedDate" timestamp without time zone,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        pm."paymentMasterId",
        pm."voucherNo",
        pm."suffixPrefixId",
        pm."paymentNo",
        pm."date",
        pm."ledgerId",
        l."ledgerName",
        pm."narration",
        pm."totalAmount",
        pm."costCentreId",
        pm."ReferenceNo",
        pm."ReferenceDate",
        pm."postedStatus",
        pm."postedBy",
        pm."postedDate",
        pm."branchId",
        pm."CreatedDate",
        pm."CreatedUser",
        pm."ModifiedDate",
        pm."ModifiedUser"
    FROM public."tbl_PaymentMaster" pm
    LEFT JOIN public."tbl_AccountLedger" l 
        ON l."ledgerId" = pm."ledgerId"

    WHERE 
        pm."branchId" = branchid

        -- ✅ USER FILTER ADDED
        AND (userId IS NULL OR pm."CreatedUser" = userId)

        AND (
            (vouchercode IS NOT NULL AND TRIM(vouchercode) <> ''
                AND pm."paymentNo" ILIKE '%' || vouchercode || '%')
            OR
            ((vouchercode IS NULL OR TRIM(vouchercode) = '')
                AND (fromdate IS NULL OR pm."date"::date >= fromdate::date)
                AND (todate IS NULL OR pm."date"::date <= todate::date))
        )

    ORDER BY pm."CreatedDate" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.payment_report_fill;

CREATE OR REPLACE FUNCTION public.payment_report_fill(
    p_fromdate timestamp without time zone,
    p_todate timestamp without time zone,
    p_ledgerid integer,
    p_branchid integer,
    p_detailed boolean,
    p_ledgername character varying,
    p_costcentreid integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "paymentMasterId" bigint,
    "SlNO" bigint,
    "Date" text,
    "VoucherNo" text,
    "Ledger" text,
    "FromLedger" text,
    "ToLedger" text,
    "Amount" numeric,
    "Narration" text,
    "DoneBy" text,
    "CostCentre" text
)
LANGUAGE plpgsql
AS $function$
DECLARE
    v_noOfDecimalPlace INT := 2;
BEGIN

/* =========================================================
   SUMMARY MODE
   ========================================================= */
IF p_detailed = FALSE THEN
    RETURN QUERY
    SELECT
        A."paymentMasterId",
        ROW_NUMBER() OVER (
            ORDER BY A."date" DESC, A."paymentMasterId" DESC
        )::BIGINT,
        TO_CHAR(A."date", 'DD-Mon-YYYY')::TEXT,
        A."paymentNo"::TEXT,
        B."ledgerName"::TEXT,
        NULL::TEXT,
        NULL::TEXT,
        ROUND(
            SUM(COALESCE(C."amount", 0))
            / COALESCE(NULLIF(MAX(C."exchangeRate"), 0), 1),
            v_noOfDecimalPlace
        ),
        A."narration"::TEXT,
        COALESCE(E."name", 'System')::TEXT,
        NULL::TEXT
    FROM "tbl_PaymentMaster" A
    LEFT JOIN "tbl_PaymentDetails"  C ON C."paymentMasterId" = A."paymentMasterId"
    LEFT JOIN "tbl_AccountLedger"   B ON B."ledgerId"        = A."ledgerId"
    LEFT JOIN "tbl_User"            E ON E."username"        = A."CreatedUser"
    WHERE
        A."branchId" = p_branchid

        -- ✅ USER FILTER ADDED
        AND (p_userid IS NULL OR A."CreatedUser" = p_userid)

        AND A."date" >= p_fromdate
        AND A."date" <  p_todate + INTERVAL '1 day'
        AND (p_ledgerid    IS NULL OR p_ledgerid = 0 OR A."ledgerId" = p_ledgerid)
        AND (p_costcentreid IS NULL OR p_costcentreid = 0 OR A."costCentreId" = p_costcentreid)
    GROUP BY
        A."paymentMasterId",
        A."date",
        A."paymentNo",
        B."ledgerName",
        A."narration",
        E."name"
    ORDER BY A."date" DESC, A."paymentMasterId" DESC;

    RETURN;
END IF;

/* =========================================================
   DETAILED MODE
   ========================================================= */
RETURN QUERY
SELECT
    A."paymentMasterId",
    ROW_NUMBER() OVER (
        ORDER BY A."date" DESC, A."paymentMasterId" DESC
    )::BIGINT,
    TO_CHAR(A."date", 'DD-Mon-YYYY')::TEXT,
    A."paymentNo"::TEXT,
    B."ledgerName"::TEXT,
    B."ledgerName"::TEXT,
    F."ledgerName"::TEXT,
    ROUND(
        C."amount" / COALESCE(NULLIF(C."exchangeRate", 0), 1),
        v_noOfDecimalPlace
    ),
    A."narration"::TEXT,
    COALESCE(E."name", 'System')::TEXT,
    NULL::TEXT
FROM "tbl_PaymentMaster" A
JOIN "tbl_PaymentDetails" C ON C."paymentMasterId" = A."paymentMasterId"
LEFT JOIN "tbl_AccountLedger" B ON B."ledgerId" = A."ledgerId"
LEFT JOIN "tbl_AccountLedger" F ON F."ledgerId" = C."ledgerId"
LEFT JOIN "tbl_User" E ON E."username" = A."CreatedUser"
WHERE
    A."branchId" = p_branchid

    -- ✅ USER FILTER ADDED
    AND (p_userid IS NULL OR A."CreatedUser" = p_userid)

    AND A."date" >= p_fromdate
    AND A."date" <  p_todate + INTERVAL '1 day'
    AND (p_ledgerid     IS NULL OR p_ledgerid = 0 OR A."ledgerId" = p_ledgerid)
    AND (p_costcentreid IS NULL OR p_costcentreid = 0 OR A."costCentreId" = p_costcentreid)
    AND (p_ledgername   IS NULL OR p_ledgername = '' OR F."ledgerName" ILIKE p_ledgername || '%')
ORDER BY A."date" DESC, A."paymentMasterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_posts;

CREATE OR REPLACE FUNCTION public.get_all_posts(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "PostId" numeric,
    "Post" character varying,
    "PinCode" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        p."PostId",
        p."Post",
        p."PinCode",
        p."branchId",
        p."CreatedDate",
        p."CreatedUser",
        p."ModifiedDate",
        p."ModifiedUser"
    FROM "tbl_Post" p
    WHERE 
        (p_branchid IS NULL OR p."branchId" = p_branchid)
        AND (p_userid IS NULL OR p."CreatedUser" = p_userid)
    ORDER BY p."PostId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_receipt_master_list;

CREATE OR REPLACE FUNCTION public.get_receipt_master_list(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    limits integer,
    page integer,
    branchid integer,
    vouchercode character varying,
    userId character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    receiptmasterid bigint,
    voucherno character varying,
    suffixprefixid integer,
    receiptno character varying,
    date timestamp without time zone,
    ledgerid integer,
    narration text,
    totalamount numeric,
    userid character varying,
    employeeid integer,
    costcentreid integer,
    referenceno character varying,
    referencedate timestamp without time zone,
    postedstatus character varying,
    postedby character varying,
    posteddate timestamp without time zone,
    vanexecutiveid character varying,
    branchid integer,
    createddate timestamp without time zone,
    createduser character varying,
    modifieddate timestamp without time zone,
    modifieduser character varying,
    "LedgerName" character varying
)
LANGUAGE sql
AS $function$
    SELECT 
        sr."receiptMasterId",
        sr."voucherNo",
        sr."suffixPrefixId",
        sr."receiptNo",
        sr."date",
        sr."ledgerId",
        sr."narration",
        sr."totalAmount",
        sr."userId",
        sr."employeeId",
        sr."costCentreId",
        sr."ReferenceNo",
        sr."ReferenceDate",
        sr."postedStatus",
        sr."postedBy",
        sr."postedDate",
        sr."vanExecutiveId",
        sr."branchId",
        sr."CreatedDate",
        sr."CreatedUser",
        sr."ModifiedDate",
        sr."ModifiedUser",
        NULL::character varying AS "LedgerName"
    FROM public."tbl_ReceiptMaster" sr
    WHERE 
        sr."branchId" = branchid

        -- ✅ USER FILTER ADDED
        AND (userId IS NULL OR sr."CreatedUser" = userId)

        AND (
            (vouchercode IS NOT NULL AND TRIM(vouchercode) <> ''
                AND sr."receiptNo" ILIKE '%' || vouchercode || '%')
            OR
            ((vouchercode IS NULL OR TRIM(vouchercode) = '')
                AND (fromdate IS NULL OR sr."date"::date >= fromdate::date)
                AND (todate IS NULL OR sr."date"::date <= todate::date))
        )
    ORDER BY sr."CreatedDate" DESC;
$function$;



DROP FUNCTION IF EXISTS public.receipt_report_fill;

CREATE OR REPLACE FUNCTION public.receipt_report_fill(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    ledgerid bigint,
    branchid integer,
    detailed boolean,
    ledgername character varying,
    employeeid bigint,
    userid character varying,
    costcentreid bigint
)
RETURNS TABLE(
    receiptmasterid character varying,
    slno bigint,
    date text,
    voucherno character varying,
    ledger character varying,
    fromledger character varying,
    amount numeric,
    narration character varying,
    ledgernarration character varying,
    doneby character varying,
    costcentre character varying
)
LANGUAGE plpgsql
AS $function$
DECLARE
    noofdecimalplace int := 2;
BEGIN

/* ================= SUMMARY REPORT ================= */
IF detailed = false THEN
    RETURN QUERY
    SELECT
        A."receiptMasterId"::varchar,
        ROW_NUMBER() OVER (ORDER BY A."date" DESC, A."receiptMasterId" DESC)::bigint,
        to_char(A."date", 'DD-Mon-YYYY')::text,
        A."receiptNo"::varchar,
        B."ledgerName"::varchar,
        NULL::varchar,
        ROUND(SUM(C."amount" / C."exchangeRate"), noofdecimalplace)::numeric,
        A."narration"::varchar,
        NULL::varchar,
        E."name"::varchar,
        NULL::varchar
    FROM "tbl_ReceiptMaster" A
    JOIN "tbl_AccountLedger"  B ON B."ledgerId" = A."ledgerId"
    JOIN "tbl_User"           E ON E."username" = A."userId"
    JOIN "tbl_Receiptdetails" C ON C."receiptMasterId" = A."receiptMasterId"
    WHERE
        A."branchId" = branchid

        -- ✅ USER FILTER ADDED
        AND (userid IS NULL OR A."userId" = userid)

        AND A."date" >= fromdate
        AND A."date" <= todate
        AND (ledgerid IS NULL OR A."ledgerId" = ledgerid)
        AND (employeeid IS NULL OR A."employeeId" = employeeid)
        AND (costcentreid IS NULL OR A."costCentreId" = costcentreid)
    GROUP BY
        A."receiptMasterId",
        A."date",
        A."receiptNo",
        B."ledgerName",
        A."narration",
        E."name"
    ORDER BY A."date" DESC, A."receiptMasterId" DESC;

    RETURN;
END IF;

/* ================= DETAILED REPORT ================= */
RETURN QUERY
SELECT
    A."receiptMasterId"::varchar,
    ROW_NUMBER() OVER (ORDER BY A."date" DESC, A."receiptMasterId" DESC)::bigint,
    to_char(A."date", 'DD-Mon-YYYY')::text,
    A."receiptNo"::varchar,
    B."ledgerName"::varchar,
    F."ledgerName"::varchar,
    ROUND(C."amount" / C."exchangeRate", noofdecimalplace)::numeric,
    A."narration"::varchar,
    C."Narration"::varchar,
    E."name"::varchar,
    NULL::varchar
FROM "tbl_ReceiptMaster" A
JOIN "tbl_AccountLedger"  B ON B."ledgerId" = A."ledgerId"
JOIN "tbl_User"           E ON E."username" = A."userId"
JOIN "tbl_Receiptdetails" C ON C."receiptMasterId" = A."receiptMasterId"
JOIN "tbl_AccountLedger"  F ON F."ledgerId" = C."ledgerId"
WHERE
    A."branchId" = branchid

    -- ✅ USER FILTER ADDED
    AND (userid IS NULL OR A."userId" = userid)

    AND A."date" >= fromdate
    AND A."date" <= todate
    AND (ledgerid IS NULL OR A."ledgerId" = ledgerid)
    AND (ledgername IS NULL OR F."ledgerName" ILIKE ledgername || '%')
    AND (employeeid IS NULL OR A."employeeId" = employeeid)
    AND (costcentreid IS NULL OR A."costCentreId" = costcentreid)

ORDER BY A."date" DESC, A."receiptMasterId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_receivable_master;

CREATE OR REPLACE FUNCTION public.get_all_receivable_master(
    fromdate timestamp without time zone,
    todate timestamp without time zone,
    limits integer,
    page integer,
    branchid integer,
    vouchercode character varying,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "ReceivableMasterId" bigint,
    "voucherNo" character varying,
    "suffixPrefixId" integer,
    "ReceivableNo" character varying,
    date timestamp without time zone,
    "ledgerId" integer,
    "partyName" character varying,
    "partyAddress" text,
    "partyPhone" character varying,
    "partyVatNo" character varying,
    narration text,
    "totalTax" numeric,
    "totalAmount" numeric,
    "costCentreId" integer,
    "ReferenceNo" character varying,
    "ReferenceDate" timestamp without time zone,
    "paymentMode" character varying,
    "CashLedgerId" integer,
    "CashRefNo" character varying,
    "CashAmount" numeric,
    "BankLedgerId" integer,
    "BankRefNo" character varying,
    "BankAmount" numeric,
    "BillBalanceAmount" numeric,
    "taxType" character varying,
    "currencyConversionId" integer,
    "exchangeRate" numeric,
    "exchangeDate" timestamp without time zone,
    "employeeId" integer,
    "postedStatus" character varying,
    "postedBy" character varying,
    "postedDate" timestamp without time zone,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "ledgerName" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        rm."ReceivableMasterId",
        rm."voucherNo",
        rm."suffixPrefixId",
        rm."ReceivableNo",
        rm."date",
        rm."ledgerId",
        rm."partyName",
        rm."partyAddress",
        rm."partyPhone",
        rm."partyVatNo",
        rm."narration",
        rm."totalTax",
        rm."totalAmount",
        rm."costCentreId",
        rm."ReferenceNo",
        rm."ReferenceDate",
        rm."paymentMode",
        rm."CashLedgerId",
        rm."CashRefNo",
        rm."CashAmount",
        rm."BankLedgerId",
        rm."BankRefNo",
        rm."BankAmount",
        rm."BillBalanceAmount",
        rm."taxType",
        rm."currencyConversionId",
        rm."exchangeRate",
        rm."exchangeDate",
        rm."employeeId",
        rm."postedStatus",
        rm."postedBy",
        rm."postedDate",
        rm."branchId",
        rm."CreatedDate",
        rm."CreatedUser",
        rm."ModifiedDate",
        rm."ModifiedUser",
        al."ledgerName"

    FROM public."tbl_ReceivableMaster" rm
    LEFT JOIN public."tbl_AccountLedger" al 
        ON rm."ledgerId" = al."ledgerId"

    WHERE 
        rm."branchId" = branchid

        -- ✅ USER FILTER ADDED
        AND (p_userid IS NULL OR rm."CreatedUser" = p_userid)

        AND (
            (vouchercode IS NOT NULL AND TRIM(vouchercode) <> ''
                AND rm."ReceivableNo" ILIKE '%' || vouchercode || '%')
            OR
            ((vouchercode IS NULL OR TRIM(vouchercode) = '')
                AND (fromdate IS NULL OR rm."date"::date >= fromdate::date)
                AND (todate IS NULL OR rm."date"::date <= todate::date))
        )

    ORDER BY rm."CreatedDate" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_religion_categories;

CREATE OR REPLACE FUNCTION public.get_all_religion_categories(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "ReligionCategoryId" numeric,
    "ReligionCategory" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        rc."ReligionCategoryId",
        rc."ReligionCategory",
        rc."branchId",
        rc."CreatedDate",
        rc."CreatedUser",
        rc."ModifiedDate",
        rc."ModifiedUser"
    FROM "tbl_ReligionCategory" rc
    WHERE 
        (p_branchid IS NULL OR rc."branchId" = p_branchid)

        -- ✅ USER FILTER ADDED
        AND (p_userid IS NULL OR rc."CreatedUser" = p_userid)

    ORDER BY rc."ReligionCategoryId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_religions;

CREATE OR REPLACE FUNCTION public.get_all_religions(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "ReligionId" numeric,
    "Religion" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        r."ReligionId",
        r."Religion",
        r."branchId",
        r."CreatedDate",
        r."CreatedUser",
        r."ModifiedDate",
        r."ModifiedUser"
    FROM public."tbl_Religion" r
    WHERE 
        (p_branchid IS NULL OR r."branchId" = p_branchid)
        AND (p_userid IS NULL OR r."CreatedUser" = p_userid)
    ORDER BY r."ReligionId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_routes;

CREATE OR REPLACE FUNCTION public.get_all_routes(
    p_branchid integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "RouteId" numeric,
    "VehicleId" numeric,
    "Route" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        r."RouteId",
        r."VehicleId",
        r."Route",
        r."Status",
        r."branchId",
        r."CreatedDate",
        r."CreatedUser",
        r."ModifiedDate",
        r."ModifiedUser"
    FROM public."tbl_Route" r
    WHERE 
        r."branchId" = p_branchid
        AND (p_userid IS NULL OR r."CreatedUser" = p_userid)
    ORDER BY r."Route";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_route_list;

CREATE OR REPLACE FUNCTION public.get_route_list(
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "RouteId" numeric,
    "Route" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        r."RouteId",
        r."Route"
    FROM public."tbl_Route" r
    WHERE 
        (p_userid IS NULL OR r."CreatedUser" = p_userid);
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_salary_advance_payment;

CREATE OR REPLACE FUNCTION public.get_all_salary_advance_payment(
    p_branchid integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "advanceMasterId" bigint,
    "voucherNo" character varying,
    "suffixPrefixId" integer,
    "advanceNo" character varying,
    date date,
    "employeeId" integer,
    "employeeName" character varying,
    "ledgerId" integer,
    "ledgerName" character varying,
    amount numeric,
    month date,
    narration character varying,
    "chequeNo" character varying,
    "chequeDate" date,
    "out_branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        sap."advanceMasterId",
        sap."voucherNo",
        sap."suffixPrefixId",
        sap."advanceNo",
        sap."date",
        sap."employeeId",
        e."employeeName",
        sap."ledgerId",
        a."ledgerName",
        sap.amount,
        sap."month",
        sap.narration,
        sap."chequeNo",
        sap."chequeDate",
        sap."branchId",
        sap."CreatedDate",
        sap."CreatedUser",
        sap."ModifiedDate",
        sap."ModifiedUser"
    FROM public."tbl_SalaryAdvancePayment" sap

    JOIN public."tbl_Employee" e
        ON e."employeeId" = sap."employeeId"

    JOIN public."tbl_AccountLedger" a
        ON a."ledgerId" = sap."ledgerId"

    WHERE 
        (p_branchid IS NULL OR sap."branchId" = p_branchid)
        AND (p_userid IS NULL OR sap."CreatedUser" = p_userid)

    ORDER BY sap."advanceMasterId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_salary_settings_details;

CREATE OR REPLACE FUNCTION public.get_all_salary_settings_details(
    p_branchid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL::character varying
)
RETURNS TABLE(
    "salarySettingsDetailsId" bigint,
    "salarySettingsId" integer,
    "payheadId" integer,
    "payheadName" character varying,
    "AmtOrPer" character varying,
    amount numeric,
    "payheadIdOf" integer,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        d."salarySettingsDetailsId",
        d."salarySettingsId",
        d."payheadId",
        p."payheadName",
        d."AmtOrPer",
        d.amount,
        d."payheadIdOf",
        d."branchId",
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser"
    FROM public."tbl_SalarySettingsDetails" d
    LEFT JOIN public."tbl_Payhead" p
        ON p."payheadId" = d."payheadId"
    WHERE 
        (p_branchid IS NULL OR d."branchId" = p_branchid)
        AND (p_userid IS NULL OR d."CreatedUser" = p_userid);

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_salary_settings;

CREATE OR REPLACE FUNCTION public.get_all_salary_settings(p_branchid integer DEFAULT NULL::integer, p_userid character varying DEFAULT NULL::character varying)
 RETURNS TABLE("salarySettingsId" bigint, "employeeId" integer, "employeeName" character varying, date date, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        s."salarySettingsId",
        s."employeeId",
        e."employeeName",
        s.date,
        s."branchId",
        s."CreatedDate",
        s."CreatedUser",
        s."ModifiedDate",
        s."ModifiedUser"
    FROM public."tbl_SalarySettings" s
    LEFT JOIN public."tbl_Employee" e
        ON e."employeeId" = s."employeeId"
    WHERE 
        (p_branchid IS NULL OR s."branchId" = p_branchid)
        AND (p_userid IS NULL OR s."CreatedUser" = p_userid)
    ORDER BY s."salarySettingsId" DESC;

END;
$function$



DROP FUNCTION IF EXISTS public.get_all_school_certificate(integer, character varying);

CREATE OR REPLACE FUNCTION public.get_all_school_certificate(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "CertificateId" bigint,
    "AccYear" character varying,
    "Admno" character varying,
    "IssueDate" date,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifedDate" timestamp without time zone,
    "ModifedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        t."CertificateId",
        t."AccYear",
        t."Admno",
        t."IssueDate",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate" AS "ModifedDate",
        t."ModifiedUser" AS "ModifedUser"
    FROM public."tbl_SchoolCertificate" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid)
    ORDER BY t."CertificateId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_sections;


CREATE OR REPLACE FUNCTION public.get_all_sections(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "SectionId" numeric,
    "Section" character varying,
    "Prefix" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        s."SectionId",
        s."Section",
        s."Prefix",
        s."branchId",
        s."CreatedDate",
        s."CreatedUser",
        s."ModifiedDate",
        s."ModifiedUser"
    FROM public."tbl_Section" s
    WHERE 
        (p_branchid IS NULL OR s."branchId" = p_branchid)
        AND (p_userid IS NULL OR s."CreatedUser" = p_userid)
    ORDER BY s."SectionId";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_attendance_details;


CREATE OR REPLACE FUNCTION public.get_all_attendance_details(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "attendanceDetailsId" bigint,
    "attendanceMasterId" integer,
    "employeeId" integer,
    "employeeName" character varying,
    status character varying,
    "OTMnt" integer,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        d."attendanceDetailsId",
        d."attendanceMasterId",
        d."employeeId",
        e."employeeName",
        d.status,
        d."OTMnt",
        d."branchId",
        d."CreatedDate",
        d."CreatedUser",
        d."ModifiedDate",
        d."ModifiedUser"
    FROM public."tbl_AttendanceDetails" d
    LEFT JOIN public."tbl_Employee" e 
        ON e."employeeId" = d."employeeId"
    WHERE 
        (p_branchid IS NULL OR d."branchId" = p_branchid)
        AND (p_userid IS NULL OR d."CreatedUser" = p_userid)
    ORDER BY d."attendanceDetailsId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_staff_attendance_master;


CREATE OR REPLACE FUNCTION public.get_all_staff_attendance_master(p_branchid integer DEFAULT NULL::integer, p_userid character varying DEFAULT NULL::character varying)
 RETURNS TABLE("attendanceMasterId" bigint, date date, narration character varying, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        m."attendanceMasterId",
        m.date,
        m.narration,
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser"
    FROM public."tbl_StaffAttendanceMaster" m
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid)
    ORDER BY m."attendanceMasterId" DESC;

END;
$function$;





DROP FUNCTION IF EXISTS public.get_all_standard;
CREATE OR REPLACE FUNCTION public.get_all_standard(
    p_branchid integer,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "StandardId" numeric,
    "Standard" character varying,
    "StandardWord" character varying,
    "OrderNo" numeric,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$
    SELECT 
        s."StandardId",
        s."Standard",
        s."StandardWord",
        s."OrderNo",
        s."branchId",
        s."CreatedDate",
        s."CreatedUser",
        s."ModifiedDate",
        s."ModifiedUser"
    FROM public."tbl_Standard" s
    WHERE 
        s."branchId" = p_branchid
        AND (p_userid IS NULL OR s."CreatedUser" = p_userid)
    ORDER BY s."OrderNo" ASC;
$function$;



DROP FUNCTION IF EXISTS public.get_all_states;

CREATE OR REPLACE FUNCTION public.get_all_states(
    p_branchid INTEGER DEFAULT NULL,
    p_userid   VARCHAR DEFAULT NULL
)
RETURNS TABLE(
    "StateId" NUMERIC,
    "State" VARCHAR,
    "branchId" INTEGER,
    "CreatedDate" TIMESTAMP,
    "CreatedUser" VARCHAR,
    "ModifiedDate" TIMESTAMP,
    "ModifiedUser" VARCHAR
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        s."StateId",
        s."State",
        s."branchId",
        s."CreatedDate",
        s."CreatedUser",
        s."ModifiedDate",
        s."ModifiedUser"
    FROM public."tbl_State" s
    WHERE
        (p_branchid IS NULL OR s."branchId" = p_branchid)
        AND (p_userid IS NULL OR s."CreatedUser" = p_userid)
    ORDER BY s."State";
END;
$function$;

DROP FUNCTION IF EXISTS public.get_all_student_admissions;

CREATE OR REPLACE FUNCTION public.get_all_student_admissions(
    p_branchid INTEGER DEFAULT NULL,
    p_userid   VARCHAR DEFAULT NULL
)
RETURNS TABLE(
    "AdmissionId" INTEGER,
    "AccYear" VARCHAR,
    "Admno" VARCHAR,
    "Scode" NUMERIC,
    "SectionId" NUMERIC,
    "Name" VARCHAR,
    "Gender" VARCHAR,
    "AadharNo" VARCHAR,
    "Father" VARCHAR,
    "Mother" VARCHAR,
    "Guardian" VARCHAR,
    "Relation" VARCHAR,
    "Occupation" VARCHAR,
    "HouseName" VARCHAR,
    "Street" VARCHAR,
    "PlaceId" NUMERIC,
    "PostId" NUMERIC,
    "DistrictId" NUMERIC,
    "StateId" NUMERIC,
    "NationalityId" NUMERIC,
    "LandPhone" VARCHAR,
    "Mobile" VARCHAR,
    "Email" VARCHAR,
    "PreTcNo" VARCHAR,
    "PreTcDate" DATE,
    "PretcSchool" VARCHAR,
    "DOJ" DATE,
    "DOB" DATE,
    "BloodGroup" VARCHAR,
    "ReligionId" NUMERIC,
    "CategoryId" NUMERIC,
    "CasteId" NUMERIC,
    "StdIdonAdm" NUMERIC,
    "DivIdonAdm" NUMERIC,
    "MadrassaAdmNo" VARCHAR,
    "MadrassaStdid" NUMERIC,
    "MadrassaDivId" NUMERIC,
    "MediumId" NUMERIC,
    "FirstLanId" NUMERIC,
    "SecondLanId" NUMERIC,
    "MotherTongueId" NUMERIC,
    "Deformity" VARCHAR,
    "IdentityMark1" VARCHAR,
    "IdentityMark2" VARCHAR,
    "TcNumber" VARCHAR,
    "TcDate" DATE,
    "TcStdId" NUMERIC,
    "TcDivId" NUMERIC,
    "ConsessionTypeId" NUMERIC,
    "RelativeStatus" BOOLEAN,
    "BusStatus" BOOLEAN,
    "ActiveStatus" VARCHAR,
    "VaccinationDate" DATE,
    "MotherMobile" VARCHAR,
    "BankName" VARCHAR,
    "AccountNo" VARCHAR,
    "ArtsSchool" VARCHAR,
    "ArtsDistrict" VARCHAR,
    "ArtsState" VARCHAR,
    "ArtsNational" VARCHAR,
    "SportsSchool" VARCHAR,
    "SportsDistrict" VARCHAR,
    "SportsState" VARCHAR,
    "SportsNational" VARCHAR,
    "PreviousClass" VARCHAR,
    "HostelStatus" BOOLEAN,
    "DOBInWords" VARCHAR,
    "PlaceofBirth" VARCHAR,
    "branchId" INTEGER,
    "CreatedDate" TIMESTAMP,
    "CreatedUser" VARCHAR,
    "ModifiedDate" TIMESTAMP,
    "ModifiedUser" VARCHAR,
    "PassportNo" VARCHAR,
    "PassportExpiry" DATE,
    "IqamaNo" VARCHAR,
    "IqamaExpiry" DATE,
    "FatherIqamaNo" VARCHAR,
    "MotherIqamaNo" VARCHAR,
    "MotherPassportNumber" VARCHAR,
    "FatherPassportNumber" VARCHAR
)
LANGUAGE sql
AS $function$

SELECT 
    s."AdmissionId",
    s."AccYear",
    s."Admno",
    s."Scode",
    s."SectionId",
    s."Name",
    s."Gender",
    s."AadharNo",
    s."Father",
    s."Mother",
    s."Guardian",
    s."Relation",
    s."Occupation",
    s."HouseName",
    s."Street",
    s."PlaceId",
    s."PostId",
    s."DistrictId",
    s."StateId",
    s."NationalityId",
    s."LandPhone",
    s."Mobile",
    s."Email",
    s."PreTcNo",
    s."PreTcDate",
    s."PretcSchool",
    s."DOJ",
    s."DOB",
    s."BloodGroup",
    s."ReligionId",
    s."CategoryId",
    s."CasteId",
    s."StdIdonAdm",
    s."DivIdonAdm",
    s."MadrassaAdmNo",
    s."MadrassaStdid",
    s."MadrassaDivId",
    s."MediumId",
    s."FirstLanId",
    s."SecondLanId",
    s."MotherTongueId",
    s."Deformity",
    s."IdentityMark1",
    s."IdentityMark2",
    s."TcNumber",
    s."TcDate",
    s."TcStdId",
    s."TcDivId",
    s."ConsessionTypeId",
    s."RelativeStatus",
    s."BusStatus",
    s."ActiveStatus",
    s."VaccinationDate",
    s."MotherMobile",
    s."BankName",
    s."AccountNo",
    s."ArtsSchool",
    s."ArtsDistrict",
    s."ArtsState",
    s."ArtsNational",
    s."SportsSchool",
    s."SportsDistrict",
    s."SportsState",
    s."SportsNational",
    s."PreviousClass",
    s."HostelStatus",
    s."DOBInWords",
    s."PlaceofBirth",
    s."branchId",
    s."CreatedDate",
    s."CreatedUser",
    s."ModifiedDate",
    s."ModifiedUser",
    s."PassportNo",
    s."PassportExpiry",
    s."IqamaNo",
    s."IqamaExpiry",
    s."FatherIqamaNo",
    s."MotherIqamaNo",
    s."MotherPassportNumber",
    s."FatherPassportNumber"

FROM public."tbl_StudentAdmission" s
WHERE 
    (p_branchid IS NULL OR s."branchId" = p_branchid)
    AND (p_userid IS NULL OR s."CreatedUser" = p_userid)

ORDER BY 
    s."AccYear",
    s."StdIdonAdm",
    s."DivIdonAdm",
    s."Gender",
    s."Name";

$function$;

DROP FUNCTION IF EXISTS public.get_all_currentstatus;

CREATE OR REPLACE FUNCTION public.get_all_currentstatus(
    p_branchid INTEGER DEFAULT NULL,
    p_userid   VARCHAR DEFAULT NULL
)
RETURNS TABLE(
    "CSId" NUMERIC,
    "AccYear" VARCHAR,
    "Admno" VARCHAR,
    "StandardId" NUMERIC,
    "StandardName" VARCHAR,
    "DivisionId" NUMERIC,
    "DivisionName" VARCHAR,
    "UpdateStatus" BOOLEAN,
    "UpdateDate" DATE,
    "AdmissionStatus" BOOLEAN,
    "ActiveStatus" VARCHAR,
    "ConsessionTypeId" NUMERIC,
    "branchId" INTEGER,
    "CreatedDate" TIMESTAMP,
    "CreatedUser" VARCHAR,
    "ModifiedDate" TIMESTAMP,
    "ModifiedUser" VARCHAR
)
LANGUAGE sql
AS $function$

SELECT
    cs."CSId",
    cs."AccYear",
    cs."Admno",
    cs."StandardId",
    st."StandardWord" AS "StandardName",
    cs."DivisionId",
    d."Division" AS "DivisionName",
    cs."UpdateStatus",
    cs."UpdateDate",
    cs."AdmissionStatus",
    cs."ActiveStatus",
    cs."ConsessionTypeId",
    cs."branchId",
    cs."CreatedDate",
    cs."CreatedUser",
    cs."ModifiedDate",
    cs."ModifiedUser"

FROM public."tbl_CurrentStatus" cs

LEFT JOIN public."tbl_Standard" st
    ON cs."StandardId" = st."StandardId"

LEFT JOIN public."tbl_Division" d
    ON cs."DivisionId" = d."DivisionId"

WHERE 
    (p_branchid IS NULL OR cs."branchId" = p_branchid)
    AND (p_userid IS NULL OR cs."CreatedUser" = p_userid)

ORDER BY 
    cs."AccYear",
    cs."StandardId",
    cs."DivisionId";

$function$;


DROP FUNCTION IF EXISTS public.get_all_student_admissions;
CREATE OR REPLACE FUNCTION public.get_all_student_admissions(p_branchid integer DEFAULT NULL::integer, p_userid character varying DEFAULT NULL::character varying)
 RETURNS TABLE("AdmissionId" integer, "AccYear" character varying, "Admno" character varying, "Scode" numeric, "SectionId" numeric, "Name" character varying, "Gender" character varying, "AadharNo" character varying, "Father" character varying, "Mother" character varying, "Guardian" character varying, "Relation" character varying, "Occupation" character varying, "HouseName" character varying, "Street" character varying, "PlaceId" numeric, "PostId" numeric, "DistrictId" numeric, "StateId" numeric, "NationalityId" numeric, "LandPhone" character varying, "Mobile" character varying, "Email" character varying, "PreTcNo" character varying, "PreTcDate" date, "PretcSchool" character varying, "DOJ" date, "DOB" date, "BloodGroup" character varying, "ReligionId" numeric, "CategoryId" numeric, "CasteId" numeric, "StdIdonAdm" numeric, "DivIdonAdm" numeric, "MadrassaAdmNo" character varying, "MadrassaStdid" numeric, "MadrassaDivId" numeric, "MediumId" numeric, "FirstLanId" numeric, "SecondLanId" numeric, "MotherTongueId" numeric, "Deformity" character varying, "IdentityMark1" character varying, "IdentityMark2" character varying, "TcNumber" character varying, "TcDate" date, "TcStdId" numeric, "TcDivId" numeric, "ConsessionTypeId" numeric, "RelativeStatus" boolean, "BusStatus" boolean, "ActiveStatus" character varying, "VaccinationDate" date, "MotherMobile" character varying, "BankName" character varying, "AccountNo" character varying, "ArtsSchool" character varying, "ArtsDistrict" character varying, "ArtsState" character varying, "ArtsNational" character varying, "SportsSchool" character varying, "SportsDistrict" character varying, "SportsState" character varying, "SportsNational" character varying, "PreviousClass" character varying, "HostelStatus" boolean, "DOBInWords" character varying, "PlaceofBirth" character varying, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying, "PassportNo" character varying, "PassportExpiry" date, "IqamaNo" character varying, "IqamaExpiry" date, "FatherIqamaNo" character varying, "MotherIqamaNo" character varying, "MotherPassportNumber" character varying, "FatherPassportNumber" character varying)
 LANGUAGE sql
AS $function$

SELECT 
    s."AdmissionId",
    s."AccYear",
    s."Admno",
    s."Scode",
    s."SectionId",
    s."Name",
    s."Gender",
    s."AadharNo",
    s."Father",
    s."Mother",
    s."Guardian",
    s."Relation",
    s."Occupation",
    s."HouseName",
    s."Street",
    s."PlaceId",
    s."PostId",
    s."DistrictId",
    s."StateId",
    s."NationalityId",
    s."LandPhone",
    s."Mobile",
    s."Email",
    s."PreTcNo",
    s."PreTcDate",
    s."PretcSchool",
    s."DOJ",
    s."DOB",
    s."BloodGroup",
    s."ReligionId",
    s."CategoryId",
    s."CasteId",
    s."StdIdonAdm",
    s."DivIdonAdm",
    s."MadrassaAdmNo",
    s."MadrassaStdid",
    s."MadrassaDivId",
    s."MediumId",
    s."FirstLanId",
    s."SecondLanId",
    s."MotherTongueId",
    s."Deformity",
    s."IdentityMark1",
    s."IdentityMark2",
    s."TcNumber",
    s."TcDate",
    s."TcStdId",
    s."TcDivId",
    s."ConsessionTypeId",
    s."RelativeStatus",
    s."BusStatus",
    s."ActiveStatus",
    s."VaccinationDate",
    s."MotherMobile",
    s."BankName",
    s."AccountNo",
    s."ArtsSchool",
    s."ArtsDistrict",
    s."ArtsState",
    s."ArtsNational",
    s."SportsSchool",
    s."SportsDistrict",
    s."SportsState",
    s."SportsNational",
    s."PreviousClass",
    s."HostelStatus",
    s."DOBInWords",
    s."PlaceofBirth",
    s."branchId",
    s."CreatedDate",
    s."CreatedUser",
    s."ModifiedDate",
    s."ModifiedUser",
    s."PassportNo",
    s."PassportExpiry",
    s."IqamaNo",
    s."IqamaExpiry",
    s."FatherIqamaNo",
    s."MotherIqamaNo",
    s."MotherPassportNumber",
    s."FatherPassportNumber"

FROM public."tbl_StudentAdmission" s
WHERE 
    (p_branchid IS NULL OR s."branchId" = p_branchid)
    AND (p_userid IS NULL OR s."CreatedUser" = p_userid)

ORDER BY 
    s."AccYear",
    s."StdIdonAdm",
    s."DivIdonAdm",
    s."Gender",
    s."Name";

$function$;

DROP FUNCTION IF EXISTS public.fn_get_relative_by_branchid;

CREATE OR REPLACE FUNCTION public.fn_get_relative_by_branchid(p_branchid integer DEFAULT NULL::integer, p_userid character varying DEFAULT NULL::character varying)
 RETURNS TABLE("Aid" numeric, "AdmNo" character varying, "RelativeAdmNo" character varying, "Relation" character varying, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        r."Aid",
        r."AdmNo",
        r."RelativeAdmNo",
        r."Relation",
        r."branchId",
        r."CreatedDate",
        r."CreatedUser",
        r."ModifiedDate",
        r."ModifiedUser"
    FROM public."tbl_Relative" r
    WHERE 
        (p_branchid IS NULL OR r."branchId" = p_branchid)
        AND (p_userid IS NULL OR r."CreatedUser" = p_userid)
    ORDER BY 
        r."AdmNo",
        r."RelativeAdmNo";
END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_student_attendance_master;

CREATE OR REPLACE FUNCTION public.get_all_student_attendance_master(
    p_branchid integer,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "StudentattendanceMasterId" bigint,
    date date,
    "AccYear" character varying,
    narration character varying,
    "StandardId" numeric,
    "DivisionId" numeric,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        m."StudentattendanceMasterId",
        m.date,
        m."AccYear",
        m.narration,
        m."StandardId",
        m."DivisionId",
        m."branchId",
        m."CreatedDate",
        m."CreatedUser",
        m."ModifiedDate",
        m."ModifiedUser"
    FROM public."tbl_StudentAttendanceMaster" m
    WHERE 
        (p_branchid IS NULL OR m."branchId" = p_branchid)
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid)  -- ✅ correct filter
    ORDER BY m.date DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.fn_studentcertificatedetailes_get_by_recordid;

CREATE OR REPLACE FUNCTION public.fn_studentcertificatedetailes_get_by_recordid(
    p_certificaterecordid bigint,
    p_userid varchar DEFAULT NULL
)
RETURNS SETOF tbl_studentcertificatedetailes
LANGUAGE sql
STABLE
AS $function$

SELECT *
FROM public.tbl_studentcertificatedetailes
WHERE 
    certificaterecordid = p_certificaterecordid
    AND (p_userid IS NULL OR createduser = p_userid)  -- ✅ user filter
ORDER BY aid DESC;

$function$;


DROP FUNCTION IF EXISTS public.fn_studentcertificaterecord_get_by_branchid;

CREATE OR REPLACE FUNCTION public.fn_studentcertificaterecord_get_by_branchid(p_branchid integer, p_userid character varying DEFAULT NULL::character varying)
 RETURNS SETOF tbl_studentcertificaterecord
 LANGUAGE sql
 STABLE
AS $function$

SELECT *
FROM public.tbl_studentcertificaterecord
WHERE 
    (p_branchid IS NULL OR branchid = p_branchid)
    AND (p_userid IS NULL OR createduser = p_userid)  -- ✅ FIXED
ORDER BY certificaterecordid DESC;

$function$;


DROP FUNCTION IF EXISTS public.fn_studentfeeremainder_get_by_branchid;

CREATE OR REPLACE FUNCTION public.fn_studentfeeremainder_get_by_branchid(
    p_branchid integer,
    p_userid varchar DEFAULT NULL
)
RETURNS SETOF tbl_studentfeeremainder
LANGUAGE sql
STABLE
AS $function$

SELECT *
FROM public.tbl_studentfeeremainder
WHERE 
    (p_branchid IS NULL OR branchid = p_branchid)
    AND (p_userid IS NULL OR createduser = p_userid)  -- ✅ user filter
ORDER BY studentfeeremainderid DESC;

$function$;




DROP FUNCTION IF EXISTS public.get_all_student_medicare;

CREATE OR REPLACE FUNCTION public.get_all_student_medicare(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "MId" bigint,
    "Admno" character varying,
    "AccYear" character varying,
    "Doctor" character varying,
    "Hospital" character varying,
    "Prescription" character varying,
    "Date" date,
    "Medicine" character varying,
    "ConsultationFee" numeric,
    "MedicineAmount" numeric,
    "Report" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        t."MId",
        t."Admno",
        t."AccYear",
        t."Doctor",
        t."Hospital",
        t."Prescription",
        t."Date",
        t."Medicine",
        t."ConsultationFee",
        t."MedicineAmount",
        t."Report",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_StudentMedicare" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid)  -- ✅ user filter

    ORDER BY
        t."AccYear",
        t."Date" DESC,
        t."Admno",
        t."MId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.fn_studentpermission_get_by_branchid;

CREATE OR REPLACE FUNCTION public.fn_studentpermission_get_by_branchid(
    p_branchid bigint,
    p_userid varchar DEFAULT NULL
)
RETURNS SETOF tbl_studentpermission
LANGUAGE sql
STABLE
AS $function$

SELECT *
FROM public.tbl_studentpermission
WHERE 
    (p_branchid IS NULL OR branchid = p_branchid)
    AND (p_userid IS NULL OR createduser = p_userid)  -- ✅ user filter
ORDER BY studentpermisionid DESC;

$function$;


DROP FUNCTION IF EXISTS public.get_all_students_abstract;

CREATE OR REPLACE FUNCTION public.get_all_students_abstract(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "CertificateId" bigint,
    "AccYear" character varying,
    "Admno" character varying,
    "IssueDate" date,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        t."CertificateId",
        t."AccYear",
        t."Admno",
        t."IssueDate",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM "tbl_StudentsAbstract" t
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid)  -- ✅ user filter
    ORDER BY t."CertificateId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_subjects;

CREATE OR REPLACE FUNCTION public.get_all_subjects(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "SubjectId" numeric,
    "SubjectName" character varying,
    "ShortName" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        s."SubjectId",
        s."SubjectName",
        s."ShortName",
        s."Status",
        s."branchId",
        s."CreatedDate",
        s."CreatedUser",
        s."ModifiedDate",
        s."ModifiedUser"
    FROM public."tbl_Subject" s
    WHERE 
        (p_branchid IS NULL OR s."branchId" = p_branchid)
        AND (p_userid IS NULL OR s."CreatedUser" = p_userid)  -- ✅ user filter
    ORDER BY s."SubjectName";
END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_tax_master;

CREATE OR REPLACE FUNCTION public.get_all_tax_master(
    p_userid varchar DEFAULT NULL
)
RETURNS SETOF "tbl_TaxMaster"
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT t.*
    FROM public."tbl_TaxMaster" AS t
    WHERE 
        (p_userid IS NULL OR t."CreatedUser" = p_userid)
    ORDER BY t."taxId";

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_timetablemaster_by_branch;

CREATE OR REPLACE FUNCTION public.get_all_timetablemaster_by_branch(
    p_branchid integer DEFAULT NULL,
    p_accyear character varying DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "timeTableMasterId" bigint,
    "AccYear" character varying,
    "Standard" character varying,
    "Division" character varying,
    "userId" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE sql
AS $function$

SELECT 
    t."timeTableMasterId",
    ay."AccYear",
    s."Standard",
    d."Division",
    t."userId",
    t."branchId",
    t."CreatedDate",
    t."CreatedUser",
    t."ModifiedDate",
    t."ModifiedUser"

FROM public."tbl_TimeTableMaster" t

LEFT JOIN public."tbl_AccYear" ay
    ON ay."AccYearId" = t."AccYear"::integer

LEFT JOIN public."tbl_Standard" s
    ON s."StandardId" = t."StandardId"

LEFT JOIN public."tbl_Division" d
    ON d."DivisionId" = t."DivisionId"

WHERE
    (p_branchid IS NULL OR t."branchId" = p_branchid)
    AND (p_accyear IS NULL OR ay."AccYear" = p_accyear)
    AND (p_userid IS NULL OR t."CreatedUser" = p_userid)

ORDER BY 
    ay."AccYear",
    s."Standard",
    d."Division",
    t."timeTableMasterId" DESC;

$function$;




DROP FUNCTION IF EXISTS public.get_timetable_by_filters;

CREATE OR REPLACE FUNCTION public.get_timetable_by_filters(
    p_accyear character varying,
    p_standardid integer,
    p_divisionid integer,
    p_branchid integer,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "timeTableMasterId" bigint,
    "AccYear" character varying,
    "StandardId" integer,
    "DivisionId" integer,
    "DayName" character varying,
    "PeriodNo" character varying,
    "SubjectId" integer,
    "SubjectName" character varying,
    "ShortName" character varying,
    "Status" boolean
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        m."timeTableMasterId",
        ay."AccYear",
        m."StandardId",
        m."DivisionId",
        d."DayName",
        d."PeriodNo",
        d."SubjectId",
        s."SubjectName",
        s."ShortName",
        s."Status"
    FROM public."tbl_TimeTableMaster" m
    JOIN public."tbl_TimeTableDetails" d
        ON d."timeTableMasterId" = m."timeTableMasterId"
    JOIN public."tbl_Subject" s
        ON s."SubjectId" = d."SubjectId"
    JOIN public."tbl_AccYear" ay
        ON ay."AccYearId"::text = m."AccYear"
    WHERE 
        ay."AccYear" = p_accyear
        AND m."StandardId" = p_standardid
        AND m."DivisionId" = p_divisionid
        AND m."branchId" = p_branchid
        AND (p_userid IS NULL OR m."CreatedUser" = p_userid)
    ORDER BY d."DayName", d."PeriodNo";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_transfer_certificates;

CREATE OR REPLACE FUNCTION public.get_all_transfer_certificates(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "transferId" bigint,
    "tcNo" character varying,
    "accYear" character varying,
    "admisionNo" character varying,
    "recognizedSchool" character varying,
    name character varying,
    parentrelationship character varying,
    identification character varying,
    nationality character varying,
    "religionandCommunity" character varying,
    "belongsTo" character varying,
    "dateofBirth" character varying,
    "dateofBirthInWords" character varying,
    standard character varying,
    "standardInWords" character varying,
    "dateOfAdmission" character varying,
    "higherStandard" character varying,
    "higherStandardWord" character varying,
    "feesDue" character varying,
    "feeConcession" character varying,
    "lastDate" date,
    "removedDate" date,
    "dateofApplication" date,
    "dateofIssue" date,
    reason character varying,
    "intendsProceeding" character varying,
    "dateofVaccination" character varying,
    "schoolDaysDate" character varying,
    "schoolDaysAttended" character varying,
    "generalConduct" character varying,
    place character varying,
    date date,
    "MotherName" character varying,
    "StdonAdm" character varying,
    "Higher_Std" character varying,
    "Higher_StdInWords" character varying,
    "Games" character varying,
    "Failed" character varying,
    "Sub1" character varying,
    "Sub2" character varying,
    "Sub3" character varying,
    "Sub4" character varying,
    "Sub5" character varying,
    "Sub6" character varying,
    "LastAppearExam" character varying,
    "Remark" character varying,
    "NCC" character varying,
    "IssuedAccYear" character varying,
    "DateOfFirstAdmission" character varying,
    "StandardFirstAdmission" character varying,
    "Address" character varying,
    "StdId" integer,
    "Standard" character varying,
    "DivId" integer,
    "Division" character varying,
    "PassOrFail" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        t."transferId",
        t."tcNo",
        t."accYear",
        t."admisionNo",
        t."recognizedSchool",
        t.name,
        t.parentrelationship,
        t.identification,
        t.nationality,
        t."religionandCommunity",
        t."belongsTo",
        t."dateofBirth",
        t."dateofBirthInWords",
        t.standard,
        t."standardInWords",
        t."dateOfAdmission",
        t."higherStandard",
        t."higherStandardWord",
        t."feesDue",
        t."feeConcession",
        t."lastDate",
        t."removedDate",
        t."dateofApplication",
        t."dateofIssue",
        t.reason,
        t."intendsProceeding",
        t."dateofVaccination",
        t."schoolDaysDate",
        t."schoolDaysAttended",
        t."generalConduct",
        t.place,
        t.date,
        t."MotherName",
        t."StdonAdm",
        t."Higher_Std",
        t."Higher_StdInWords",
        t."Games",
        t."Failed",
        t."Sub1",
        t."Sub2",
        t."Sub3",
        t."Sub4",
        t."Sub5",
        t."Sub6",
        t."LastAppearExam",
        t."Remark",
        t."NCC",
        t."IssuedAccYear",
        t."DateOfFirstAdmission",
        t."StandardFirstAdmission",
        t."Address",
        t."StdId",
        s."Standard"::varchar,
        t."DivId",
        d."Division"::varchar,
        t."PassOrFail",
        t."branchId",
        t."CreatedDate",
        t."CreatedUser",
        t."ModifiedDate",
        t."ModifiedUser"
    FROM public."tbl_TransferCertificate" t
    LEFT JOIN public."tbl_Standard" s 
        ON s."StandardId" = t."StdId"
    LEFT JOIN public."tbl_Division" d 
        ON d."DivisionId" = t."DivId"
    WHERE 
        (p_branchid IS NULL OR t."branchId" = p_branchid)
        AND (p_userid IS NULL OR t."CreatedUser" = p_userid)
    ORDER BY t."transferId" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_users;

CREATE OR REPLACE FUNCTION public.get_all_users(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    id bigint,
    username character varying,
    password character varying,
    name text,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "employeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "usergroupId" integer,
    "employeeName" character varying,
    "usergroupName" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        u.id,
        u.username,
        u.password,
        u.name,
        u."CreatedDate",
        u."CreatedUser",
        u."ModifiedDate",
        u."ModifiedUser",
        u."employeeId",
        u."Status",
        u."branchId",
        u."usergroupId",
        e."employeeName",
        g."usergroupName"
    FROM public."tbl_User" u
    LEFT JOIN public."tbl_Employee" e
        ON u."employeeId" = e."employeeId"
    LEFT JOIN public."tbl_UserGroup" g
        ON g."usergroupId" = u."usergroupId"
    WHERE 
        (p_branchid IS NULL OR u."branchId" = p_branchid)
        AND (p_userid IS NULL OR u."username" = p_userid)
    ORDER BY u.id;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_user_groups;

CREATE OR REPLACE FUNCTION public.get_all_user_groups(
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "usergroupId" bigint,
    "usergroupName" character varying,
    "activeStatus" smallint,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        ug."usergroupId",
        ug."usergroupName",
        ug."activeStatus",
        ug."CreatedDate",
        ug."CreatedUser",
        ug."ModifiedDate",
        ug."ModifiedUser"
    FROM public."tbl_UserGroup" AS ug
    WHERE
        (p_userid IS NULL OR ug."CreatedUser" = p_userid)
    ORDER BY ug."usergroupId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_user_privileges;

CREATE OR REPLACE FUNCTION public.get_all_user_privileges(
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    privilege_id bigint,
    usergroup_id integer,
    window_name character varying,
    can_all boolean,
    can_add boolean,
    can_edit boolean,
    can_delete boolean,
    can_post boolean,
    can_view boolean,
    can_home boolean,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        up."privilege_id",
        up."usergroup_id",
        up."window_name",
        up."can_all",
        up."can_add",
        up."can_edit",
        up."can_delete",
        up."can_post",
        up."can_view",
        up."can_home",
        up."CreatedDate",
        up."CreatedUser",
        up."ModifiedDate",
        up."ModifiedUser"
    FROM public."tbl_UserPrivileges" AS up
    WHERE
        (p_userid IS NULL OR up."CreatedUser" = p_userid)
    ORDER BY up."privilege_id" ASC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_vehicleregister;

CREATE OR REPLACE FUNCTION public.get_all_vehicleregister(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "VehicleId" numeric,
    "VehicleNo" character varying,
    "VehicleTypeId" numeric,
    "VehicleRegisterNo" character varying,
    "StaffId" numeric,
    "NoOfSeat" numeric,
    "Status" boolean,
    "LedgerId" character varying,
    "InsuranceStart" date,
    "InsuranceEnd" date,
    "TaxStart" date,
    "TaxEnd" date,
    "PollutionStart" date,
    "PollutionEnd" date,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        vr."VehicleId",
        vr."VehicleNo",
        vr."VehicleTypeId",
        vr."VehicleRegisterNo",
        vr."StaffId",
        vr."NoOfSeat",
        vr."Status",
        vr."LedgerId",
        vr."InsuranceStart",
        vr."InsuranceEnd",
        vr."TaxStart",
        vr."TaxEnd",
        vr."PollutionStart",
        vr."PollutionEnd",
        vr."branchId",
        vr."CreatedDate",
        vr."CreatedUser",
        vr."ModifiedDate",
        vr."ModifiedUser"
    FROM public."tbl_VehicleRegister" vr
    WHERE 
        (p_branchid IS NULL OR vr."branchId" = p_branchid)
        AND (p_userid IS NULL OR vr."CreatedUser" = p_userid)
    ORDER BY vr."VehicleId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_vehicle_number;

CREATE OR REPLACE FUNCTION public.get_vehicle_number(
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "VehicleId" numeric,
    "VehicleNo" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        v."VehicleId",
        v."VehicleNo"
    FROM public."tbl_VehicleRegister" v
    WHERE
        (p_userid IS NULL OR v."CreatedUser" = p_userid)
    ORDER BY v."VehicleNo";

END;
$function$;

DROP FUNCTION IF EXISTS public.get_all_vehicletype;

CREATE OR REPLACE FUNCTION public.get_all_vehicletype(
    p_vehicletypeid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "VehicleTypeId" numeric,
    "VehicleType" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        vt."VehicleTypeId",
        vt."VehicleType",
        vt."branchId",
        vt."CreatedDate",
        vt."CreatedUser"
    FROM public."tbl_VehicleType" vt
    WHERE
        (p_vehicletypeid IS NULL OR vt."VehicleTypeId" = p_vehicletypeid)
        AND (p_userid IS NULL OR vt."CreatedUser" = p_userid)
    ORDER BY vt."VehicleTypeId";

END;
$function$;




DROP FUNCTION IF EXISTS public.get_all_visitors;

CREATE OR REPLACE FUNCTION public.get_all_visitors(
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "VisitorsId" bigint,
    "visitorName" character varying,
    "Address" text,
    "Phone" character varying,
    "idProof" character varying,
    purpose character varying,
    person_to_meet character varying,
    in_time timestamp without time zone,
    out_time timestamp without time zone,
    remarks text,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "branchId" integer
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        v."VisitorsId",
        v."visitorName",
        v."Address",
        v."Phone",
        v."idProof",
        v.purpose,
        v.person_to_meet,
        v.in_time,
        v.out_time,
        v.remarks,
        v."CreatedDate",
        v."CreatedUser",
        v."ModifiedDate",
        v."ModifiedUser",
        v."branchId"
    FROM public."tbl_FO_VisitorsRegister" v
    WHERE 
        (p_branchid IS NULL OR v."branchId" = p_branchid)
        AND (p_userid IS NULL OR v."CreatedUser" = p_userid)
    ORDER BY v."VisitorsId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_students;

CREATE OR REPLACE FUNCTION public.get_students(
    p_accyear text,
    p_standardid integer,
    p_divisionid integer,
    p_gender text,
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "Admno" text,
    "Name" text,
    "Gender" text
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        a."Admno"::TEXT,
        a."Name"::TEXT,
        a."Gender"::TEXT
    FROM public."tbl_StudentAdmission" a
    JOIN public."tbl_CurrentStatus" c
        ON c."Admno" = a."Admno"
    WHERE 
        (p_accyear IS NULL OR c."AccYear" = p_accyear)
        AND (p_standardid IS NULL OR c."StandardId" = p_standardid)
        AND (p_divisionid IS NULL OR c."DivisionId" = p_divisionid)
        AND (p_branchid IS NULL OR a."branchId" = p_branchid)
        AND (
            p_userid IS NULL 
            OR a."CreatedUser" = p_userid
        )
        AND (
            p_gender IS NULL
            OR p_gender ILIKE 'all'
            OR a."Gender" ILIKE p_gender
        )
        AND COALESCE(c."UpdateStatus", false) = false

    ORDER BY 
        c."AccYear",
        c."StandardId",
        c."DivisionId",
        a."Gender",
        a."Name";

END;
$function$;


DROP FUNCTION IF EXISTS public.fn_get_student_profile;

CREATE OR REPLACE FUNCTION public.fn_get_student_profile(
    p_acc_year character varying,
    p_adm_no character varying,
    p_branchid integer DEFAULT NULL,
    p_userid varchar DEFAULT NULL
)
RETURNS TABLE(
    "Name" text,
    "Gender" text,
    "Father" text,
    "Mother" text,
    "Mobile" text,
    "AccYear" text,
    "StandardId" numeric,
    "Standard" text,
    "DivisionId" numeric,
    "Division" text,
    "ConsessionTypeId" numeric,
    "ConsessionType" text,
    "VehicleNo" text,
    "Route" text,
    "BoardingPointId" numeric,
    "Fare" numeric,
    "Image" text
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT DISTINCT ON (sa."Admno", sa."AccYear")
        sa."Name"::text,
        sa."Gender"::text,
        sa."Father"::text,
        sa."Mother"::text,
        sa."Mobile"::text,
        cs."AccYear"::text,
        cs."StandardId",
        st."Standard"::text,
        cs."DivisionId",
        dv."Division"::text,
        cs."ConsessionTypeId",
        ct."ConsessionType"::text,
        vr."VehicleNo"::text,
        rt."Route"::text,
        br."BoardingPointId",
        br."Fare",
        sa."Image"::text
    FROM public."tbl_StudentAdmission" sa
    INNER JOIN public."tbl_CurrentStatus" cs
        ON cs."Admno" = sa."Admno"
       AND cs."AccYear" = sa."AccYear"
    LEFT JOIN public."tbl_Standard" st
        ON st."StandardId" = cs."StandardId"
    LEFT JOIN public."tbl_Division" dv
        ON dv."DivisionId" = cs."DivisionId"
    LEFT JOIN public."tbl_ConsessionType" ct
        ON ct."ConsessionTypeId" = cs."ConsessionTypeId"
    LEFT JOIN public."tbl_BusRegister" br
        ON br."AdmNo" = sa."Admno"
       AND br."AccYear" = sa."AccYear"
       AND br."Status" = TRUE
    LEFT JOIN public."tbl_VehicleRegister" vr
        ON vr."VehicleId" = br."VehicleId"
    LEFT JOIN public."tbl_Route" rt
        ON rt."RouteId" = br."RouteId"
    WHERE 
        sa."AccYear" = p_acc_year
        AND sa."Admno" = p_adm_no
        AND (p_branchid IS NULL OR sa."branchId" = p_branchid)
        AND (p_userid IS NULL OR sa."CreatedUser" = p_userid)

    ORDER BY 
        sa."Admno",
        sa."AccYear",
        cs."StandardId" NULLS LAST;

END;
$function$;




DROP FUNCTION IF EXISTS public.fee_payment_pending_list_grid_fill;

CREATE OR REPLACE FUNCTION public.fee_payment_pending_list_grid_fill(
    p_accyear character varying,
    p_admissionno character varying,
    p_userid integer DEFAULT NULL::integer
)
RETURNS TABLE(
    "AccYear" character varying,
    "FeeMonthId" numeric,
    "FeeMonth" character varying,
    "LedgerId" bigint,
    "LedgerName" character varying,
    "Amount" numeric,
    "PaidAmount" numeric,
    "FeePaymentDetailsId" numeric,
    "taxId" character varying,
    "taxType" character varying,
    "taxAmount" numeric,
    "FloodCess" numeric,
    "Narration" text
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        FPM."AccYear",
        FM."FeeMonthId",
        FM."FeeMonth",
        AL."ledgerId",
        AL."ledgerName",
        
        ROUND(COALESCE(FPD."DueAmount",0) - COALESCE(FPD."PaidAmount",0), 2)::NUMERIC(18,2) AS "Amount",
        
        0.00::NUMERIC(18,2) AS "PaidAmount",
        
        FPD."FeePaymentDetailsId",
        FPD."taxId",
        FPD."taxType",
        
        0.00::NUMERIC(18,2) AS "taxAmount",
        0.00::NUMERIC(18,2) AS "FloodCess",
        
        ''::TEXT AS "Narration"

    FROM "tbl_FeePaymentMaster" FPM
    
    LEFT JOIN "tbl_FeePaymentDetails" FPD 
        ON FPM."FeePaymentMasterId" = FPD."FeePaymentMasterId"
    
    LEFT JOIN "tbl_CurrentStatus" CS 
        ON CS."Admno" = FPM."Admno" 
        AND CS."AccYear" = FPM."AccYear"
    
    LEFT JOIN "tbl_AccountLedger" AL 
        ON FPD."LedgerId"::BIGINT = AL."ledgerId"
    
    LEFT JOIN "tbl_FeeMonth" FM 
        ON FPD."FeeMonthId" = FM."FeeMonthId"

    WHERE 
        CS."AccYear" = p_accyear
        AND CS."Admno" = p_admissionno
        
        -- optional user filter (safe addition)
        AND (p_userid IS NULL OR FPM."CreatedUser" = p_userid::varchar)

        AND FPD."PaidStatus" = false

        AND NOT EXISTS (
            SELECT 1
            FROM "tbl_FeePaymentCancel" FPC
            WHERE 
                FPC."FeeMonthId" = FPD."FeeMonthId"
                AND FPC."LedgerId" = FPD."LedgerId"::INTEGER
                AND FPC."AccYear" = FPM."AccYear"
                AND FPC."AccYear" = p_accyear
                AND FPC."AdmNo" = p_admissionno
        )

    ORDER BY FM."OrderNo";

END;
$function$;





DROP FUNCTION IF EXISTS public.fee_payment_student_fee_settings_grid_fill;

CREATE OR REPLACE FUNCTION public.fee_payment_student_fee_settings_grid_fill(p_accyear character varying, p_admissionno character varying, p_userid character varying DEFAULT NULL::character varying)
 RETURNS TABLE("AccYear" character varying, "FeeMonthId" numeric, "FeeMonth" character varying, "LedgerId" character varying, "LedgerName" character varying, "Amount" numeric, "PaidAmount" numeric, "FeePaymentDetailsId" numeric, "taxId" character varying, "taxName" character varying, "TaxAmt" numeric, "FloodCess" numeric, "Narration" character varying)
 LANGUAGE plpgsql
AS $function$

DECLARE
    v_admissionstatus       BOOLEAN;
    v_consessionpercentage  NUMERIC;
    v_busstatus             BOOLEAN := FALSE;
    v_hostalstatus          BOOLEAN := FALSE;

BEGIN

    -- Admission Status
    SELECT cs."AdmissionStatus"
    INTO v_admissionstatus
    FROM "tbl_CurrentStatus" cs
    WHERE cs."Admno" = p_admissionno
      AND cs."AccYear" = p_accyear
      AND (p_userid IS NULL OR cs."CreatedUser" = p_userid)
    LIMIT 1;

    -- Concession Percentage
    SELECT ct."Percentage"
    INTO v_consessionpercentage
    FROM "tbl_CurrentStatus" cs
    LEFT JOIN "tbl_ConsessionType" ct
        ON cs."ConsessionTypeId" = ct."ConsessionTypeId"
    WHERE cs."Admno" = p_admissionno
      AND cs."AccYear" = p_accyear
      AND (p_userid IS NULL OR cs."CreatedUser" = p_userid)
    LIMIT 1;

    -- Bus Status
    SELECT EXISTS (
        SELECT 1
        FROM "tbl_BusRegister" br
        WHERE br."AdmNo" = p_admissionno
          AND br."Status" = TRUE
          AND br."AccYear" = p_accyear
    )
    INTO v_busstatus;

    v_hostalstatus := FALSE;

    ----------------------------------------------------------------------
    -- NEW ADMISSION
    ----------------------------------------------------------------------
    IF COALESCE(v_admissionstatus, FALSE) <> FALSE THEN

        RETURN QUERY
        SELECT * FROM (
            SELECT
                fs."AccYear",
                fm."FeeMonthId",
                fm."FeeMonth",
                CASE
                    WHEN fs."LedgerId" = '42' THEN vr."LedgerId"::varchar
                    ELSE fs."LedgerId"
                END AS "LedgerId",
                al."ledgerName" AS "LedgerName",
                ROUND(
                    CASE
                        WHEN fs."Consession" = TRUE
                            THEN (fs."Amount" / 100 * (100 - COALESCE(v_consessionpercentage, 0)))
                        ELSE fs."Amount"
                    END, 2
                )::numeric AS "Amount",
                0.00::numeric AS "PaidAmount",
                0::numeric AS "FeePaymentDetailsId",
                tm."taxId"::varchar AS "taxId",
                tm."taxName",
                0.00::numeric AS "TaxAmt",
                0.00::numeric AS "FloodCess",
                ''::varchar AS "Narration",
                fm."OrderNo"
            FROM "tbl_FeeSetting" fs
            LEFT JOIN "tbl_AccountLedger" al
                ON fs."LedgerId" = al."ledgerId"::varchar
            LEFT JOIN "tbl_FeeMonth" fm
                ON fs."FeeMonthId" = fm."FeeMonthId"
            LEFT JOIN "tbl_CurrentStatus" cs
                ON cs."StandardId" = fs."StandardId"
            LEFT JOIN "tbl_BusRegister" br
                ON br."AdmNo" = cs."Admno"
               AND br."AccYear" = cs."AccYear"
            LEFT JOIN "tbl_VehicleRegister" vr
                ON vr."VehicleId" = br."VehicleId"
            LEFT JOIN "tbl_TaxMaster" tm
                ON fs."taxId"::bigint = tm."taxId"
            WHERE fs."AccYear" = cs."AccYear"
              AND cs."AccYear" = p_accyear
              AND cs."Admno" = p_admissionno
              AND (p_userid IS NULL OR fs."CreatedUser" = p_userid)
              AND fs."NewAdmission" IN ('All', 'New Admission')
        ) result
        ORDER BY result."FeeMonthId";

    ----------------------------------------------------------------------
    -- OLD ADMISSION
    ----------------------------------------------------------------------
    ELSE

        RETURN QUERY
        SELECT * FROM (
            SELECT
                fs."AccYear",
                fm."FeeMonthId",
                fm."FeeMonth",
                CASE
                    WHEN fs."LedgerId" = '42' THEN vr."LedgerId"::varchar
                    ELSE fs."LedgerId"
                END AS "LedgerId",
                al."ledgerName" AS "LedgerName",
                ROUND(
                    CASE
                        WHEN fs."Consession" = TRUE
                            THEN (fs."Amount" / 100 * (100 - COALESCE(v_consessionpercentage, 0)))
                        ELSE fs."Amount"
                    END, 2
                )::numeric AS "Amount",
                0.00::numeric AS "PaidAmount",
                0::numeric AS "FeePaymentDetailsId",
                tm."taxId"::varchar AS "taxId",
                tm."taxName",
                0.00::numeric AS "TaxAmt",
                0.00::numeric AS "FloodCess",
                ''::varchar AS "Narration",
                fm."OrderNo"
            FROM "tbl_FeeSetting" fs
            LEFT JOIN "tbl_AccountLedger" al
                ON fs."LedgerId" = al."ledgerId"::varchar
            LEFT JOIN "tbl_FeeMonth" fm
                ON fs."FeeMonthId" = fm."FeeMonthId"
            LEFT JOIN "tbl_CurrentStatus" cs
                ON cs."StandardId" = fs."StandardId"
            LEFT JOIN "tbl_BusRegister" br
                ON br."AdmNo" = cs."Admno"
               AND br."AccYear" = cs."AccYear"
            LEFT JOIN "tbl_VehicleRegister" vr
                ON vr."VehicleId" = br."VehicleId"
            LEFT JOIN "tbl_TaxMaster" tm
                ON fs."taxId"::bigint = tm."taxId"
            WHERE fs."AccYear" = cs."AccYear"
              AND cs."AccYear" = p_accyear
              AND cs."Admno" = p_admissionno
              AND (p_userid IS NULL OR fs."CreatedUser" = p_userid)
              AND fs."NewAdmission" IN ('All', 'Old Admission')
        ) result
        ORDER BY result."FeeMonthId";

    END IF;

END;
$function$;




DROP FUNCTION IF EXISTS public.consession_type_report;

CREATE OR REPLACE FUNCTION public.consession_type_report(
    p_standardid numeric,
    p_divisionid numeric,
    p_accyear character varying,
    p_consessiontypeid numeric,
    p_userid integer DEFAULT NULL::integer
)
RETURNS TABLE(
    "AdmissionId" numeric,
    "Admno" character varying,
    "Name" character varying,
    "Standard" character varying,
    "Division" character varying,
    "Mobile" character varying,
    "TotalFee" numeric,
    "PaidAmount" numeric,
    "ConsessionAmount" numeric
)
LANGUAGE plpgsql
AS $function$
BEGIN
RETURN QUERY

SELECT 
    TotalCon."AdmissionId",
    TotalCon."Admno",
    TotalCon."Name",
    TotalCon."Standard",
    TotalCon."Division",
    TotalCon."Mobile",
    TotalAmt."Amount" AS "TotalFee",
    TotalCon."Amount" AS "PaidAmount",
    (TotalAmt."Amount" - TotalCon."Amount") AS "ConsessionAmount"

FROM 
(
    SELECT 
        ConAmt."AdmissionId",
        ConAmt."Admno",
        ConAmt."Name",
        ConAmt."Gender",
        ConAmt."StandardId",
        ConAmt."Standard",
        ConAmt."DivisionId",
        ConAmt."Division",
        ConAmt."Mobile",
        ConAmt."Amount"
    FROM (
        
        -- OLD ADMISSION
        SELECT 
            A."AdmissionId"::NUMERIC AS "AdmissionId",
            A."Admno",
            A."Name",
            A."Gender",
            C."StandardId",
            StdCS."Standard",
            C."DivisionId",
            DivCS."Division",
            A."Mobile",

            COALESCE(SUM(
                ROUND(
                    CASE 
                        WHEN FS."Consession" = 'True' 
                        THEN (FS."Amount"/100*(100-CT."Percentage"))
                        ELSE FS."Amount"
                    END
                ,2)
            ),0) AS "Amount"

        FROM "tbl_StudentAdmission" A
        LEFT JOIN "tbl_CurrentStatus" C ON A."Admno" = C."Admno"
        LEFT JOIN "tbl_FeeSetting" FS 
            ON FS."AccYear" = C."AccYear" 
            AND FS."StandardId" = C."StandardId"
        LEFT JOIN "tbl_FeeMonth" FM 
            ON FS."FeeMonthId" = FM."FeeMonthId"
        LEFT JOIN "tbl_Division" DivCS 
            ON DivCS."DivisionId" = C."DivisionId"
        LEFT JOIN "tbl_Standard" StdCS 
            ON StdCS."StandardId" = C."StandardId"
        LEFT JOIN "tbl_ConsessionType" CT 
            ON CT."ConsessionTypeId" = C."ConsessionTypeId"

        WHERE 
            C."ActiveStatus" = 'Tc Not Issued'
            AND C."AccYear" = p_accyear
            AND C."AdmissionStatus" = 'False'
            AND (FS."NewAdmission" = 'All' OR FS."NewAdmission" = 'Old Admission')
            AND C."StandardId" = CASE WHEN p_standardid = 0 THEN C."StandardId" ELSE p_standardid END
            AND C."DivisionId" = CASE WHEN p_divisionid = 0 THEN C."DivisionId" ELSE p_divisionid END
            AND C."ConsessionTypeId" = CASE WHEN p_consessiontypeid = 0 THEN C."ConsessionTypeId" ELSE p_consessiontypeid END
            AND C."ConsessionTypeId" != 1

            -- ✅ USER FILTER ADDED
            AND (p_userid IS NULL OR A."CreatedUser" = p_userid::varchar)

        GROUP BY 
            A."AdmissionId", A."Admno", A."Name", A."Gender",
            C."StandardId", C."DivisionId",
            A."Mobile", StdCS."Standard", DivCS."Division"

        UNION ALL

        -- NEW ADMISSION
        SELECT 
            A."AdmissionId"::NUMERIC,
            A."Admno",
            A."Name",
            A."Gender",
            C."StandardId",
            StdCS."Standard",
            C."DivisionId",
            DivCS."Division",
            A."Mobile",

            COALESCE(SUM(
                ROUND(
                    CASE 
                        WHEN FS."Consession" = 'True' 
                        THEN (FS."Amount"/100*(100-CT."Percentage"))
                        ELSE FS."Amount"
                    END
                ,2)
            ),0)

        FROM "tbl_StudentAdmission" A
        LEFT JOIN "tbl_CurrentStatus" C ON A."Admno" = C."Admno"
        LEFT JOIN "tbl_FeeSetting" FS 
            ON FS."AccYear" = C."AccYear" 
            AND FS."StandardId" = C."StandardId"
        LEFT JOIN "tbl_Division" DivCS ON DivCS."DivisionId" = C."DivisionId"
        LEFT JOIN "tbl_Standard" StdCS ON StdCS."StandardId" = C."StandardId"
        LEFT JOIN "tbl_ConsessionType" CT ON CT."ConsessionTypeId" = C."ConsessionTypeId"

        WHERE 
            C."ActiveStatus" = 'Tc Not Issued'
            AND C."AccYear" = p_accyear
            AND C."AdmissionStatus" = 'True'
            AND C."StandardId" = CASE WHEN p_standardid = 0 THEN C."StandardId" ELSE p_standardid END
            AND C."DivisionId" = CASE WHEN p_divisionid = 0 THEN C."DivisionId" ELSE p_divisionid END
            AND C."ConsessionTypeId" = CASE WHEN p_consessiontypeid = 0 THEN C."ConsessionTypeId" ELSE p_consessiontypeid END
            AND C."ConsessionTypeId" != 1

            -- ✅ USER FILTER ADDED
            AND (p_userid IS NULL OR A."CreatedUser" = p_userid::varchar)

        GROUP BY 
            A."AdmissionId", A."Admno", A."Name", A."Gender",
            C."StandardId", C."DivisionId",
            A."Mobile", StdCS."Standard", DivCS."Division"

    ) ConAmt
) TotalCon

JOIN (
    SELECT 
        A."Admno",
        COALESCE(SUM(FS."Amount"),0) AS "Amount"
    FROM "tbl_StudentAdmission" A
    LEFT JOIN "tbl_CurrentStatus" C ON A."Admno" = C."Admno"
    LEFT JOIN "tbl_FeeSetting" FS 
        ON FS."AccYear" = C."AccYear" 
        AND FS."StandardId" = C."StandardId"
    WHERE 
        C."ActiveStatus" = 'Tc Not Issued'
        AND C."AccYear" = p_accyear
    GROUP BY A."Admno"
) TotalAmt

ON TotalCon."Admno" = TotalAmt."Admno"

ORDER BY 
    TotalCon."StandardId",
    TotalCon."DivisionId",
    TotalCon."Gender",
    TotalCon."Name";

END;
$function$;





DROP FUNCTION IF EXISTS public.fee_payment_daily_collection_report;

CREATE OR REPLACE FUNCTION public.fee_payment_daily_collection_report(
    p_standardid integer,
    p_divisionid integer,
    p_accyear character varying,
    p_feedate date,
    p_criteria character varying DEFAULT NULL::character varying,
    p_checkamnt numeric DEFAULT NULL::numeric,
    p_ledgerid numeric DEFAULT 0,
    p_userid integer DEFAULT NULL::integer
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "Standard" character varying,
    "Division" character varying,
    "VoucherNo" character varying,
    "Ledger" character varying,
    "Mobile" character varying,
    "Total" numeric
)
LANGUAGE plpgsql
AS $function$
BEGIN

RETURN QUERY
SELECT 
    A."Admno",
    A."Name",
    S."Standard",
    D."Division",
    P."voucherNo",
    AL."ledgerName" AS "Ledger",
    A."Mobile",
    COALESCE(SUM(DE."PaidAmount"),0)::NUMERIC AS "Total"

FROM "tbl_StudentAdmission" A

JOIN "tbl_CurrentStatus" C 
    ON A."Admno" = C."Admno"

JOIN "tbl_FeePaymentMaster" P
    ON A."Admno" = P."Admno"
    AND P."Date" = p_feedate

JOIN "tbl_FeePaymentDetails" DE 
    ON P."FeePaymentMasterId" = DE."FeePaymentMasterId"

LEFT JOIN "tbl_AccountLedger" AL 
    ON AL."ledgerId" = DE."LedgerId"::BIGINT

JOIN "tbl_Standard" S 
    ON C."StandardId" = S."StandardId"

JOIN "tbl_Division" D 
    ON C."DivisionId" = D."DivisionId"

WHERE 
    C."AccYear" = p_accyear
    AND (p_standardid = 0 OR C."StandardId" = p_standardid)
    AND (p_divisionid = 0 OR C."DivisionId" = p_divisionid)
    AND (p_ledgerid = 0 OR P."LedgerId"::NUMERIC = p_ledgerid)

    -- ✅ USER FILTER ADDED
    AND (p_userid IS NULL OR A."CreatedUser" = p_userid::varchar)

GROUP BY 
    A."Admno",
    A."Name",
    S."Standard",
    D."Division",
    P."voucherNo",
    AL."ledgerName",
    A."Mobile"

ORDER BY 
    P."voucherNo";

END;
$function$;





DROP FUNCTION IF EXISTS public.fn_get_class_structure;

CREATE OR REPLACE FUNCTION public.fn_get_class_structure(
    p_accyear text,
    p_employeeid text DEFAULT NULL,
    p_userid text DEFAULT NULL
)
RETURNS json
LANGUAGE plpgsql
AS $function$
DECLARE
    result json;
BEGIN

    SELECT json_agg(
        json_build_object(
            'StandardId', final_data."StandardId",
            'DivisionId', final_data."DivisionId",
            'Standard', final_data."Standard",
            'Division', final_data."Division"
        )
        ORDER BY final_data."OrderNo"
    )
    INTO result
    FROM (
        SELECT DISTINCT
            cs."StandardId",
            cs."DivisionId",
            s."Standard",
            d."Division",
            s."OrderNo"

        FROM public."tbl_CurrentStatus" cs

        JOIN public."tbl_Standard" s
            ON s."StandardId" = cs."StandardId"

        JOIN public."tbl_Division" d
            ON d."DivisionId" = cs."DivisionId"

        WHERE cs."AccYear" = p_accyear

        -- ✅ Employee filter
        AND (
            p_employeeid IS NULL
            OR p_employeeid = ''
            OR EXISTS (
                SELECT 1
                FROM public."tbl_ClassCharge" cc
                JOIN public."tbl_ClassChargeDetails" cd
                    ON cd."ClassChargeId" = cc."ClassChargeId"
                WHERE cc."AccYear" = cs."AccYear"
                  AND cc."EmployeeId" = p_employeeid
                  AND cd."StandardId" = cs."StandardId"
                  AND cd."DivisionId" = cs."DivisionId"
            )
        )

        -- ✅ USER FILTER from CreatedUser
        AND (
            p_userid IS NULL
            OR p_userid = ''
            OR cs."CreatedUser" = p_userid
        )

        ORDER BY s."OrderNo"

    ) final_data;

    RETURN COALESCE(result, '[]'::json);
END;
$function$;



DROP FUNCTION IF EXISTS public.studentwise_attendance_report_bymonth;

CREATE OR REPLACE FUNCTION public.studentwise_attendance_report_bymonth(
    p_branchid integer,
    p_accyear character varying,
    p_admno character varying,
    p_month integer,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "Gender" character varying,
    "Day1" text, "Day2" text, "Day3" text, "Day4" text, "Day5" text,
    "Day6" text, "Day7" text, "Day8" text, "Day9" text, "Day10" text,
    "Day11" text, "Day12" text, "Day13" text, "Day14" text, "Day15" text,
    "Day16" text, "Day17" text, "Day18" text, "Day19" text, "Day20" text,
    "Day21" text, "Day22" text, "Day23" text, "Day24" text, "Day25" text,
    "Day26" text, "Day27" text, "Day28" text, "Day29" text, "Day30" text,
    "Day31" text,
    "TotalPresent" numeric,
    "TotalAbsent" numeric
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        A."Admno",
        A."Name",
        A."Gender",

        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 1 THEN D."status" END)::text AS "Day1",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 2 THEN D."status" END)::text AS "Day2",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 3 THEN D."status" END)::text AS "Day3",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 4 THEN D."status" END)::text AS "Day4",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 5 THEN D."status" END)::text AS "Day5",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 6 THEN D."status" END)::text AS "Day6",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 7 THEN D."status" END)::text AS "Day7",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 8 THEN D."status" END)::text AS "Day8",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 9 THEN D."status" END)::text AS "Day9",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 10 THEN D."status" END)::text AS "Day10",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 11 THEN D."status" END)::text AS "Day11",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 12 THEN D."status" END)::text AS "Day12",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 13 THEN D."status" END)::text AS "Day13",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 14 THEN D."status" END)::text AS "Day14",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 15 THEN D."status" END)::text AS "Day15",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 16 THEN D."status" END)::text AS "Day16",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 17 THEN D."status" END)::text AS "Day17",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 18 THEN D."status" END)::text AS "Day18",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 19 THEN D."status" END)::text AS "Day19",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 20 THEN D."status" END)::text AS "Day20",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 21 THEN D."status" END)::text AS "Day21",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 22 THEN D."status" END)::text AS "Day22",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 23 THEN D."status" END)::text AS "Day23",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 24 THEN D."status" END)::text AS "Day24",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 25 THEN D."status" END)::text AS "Day25",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 26 THEN D."status" END)::text AS "Day26",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 27 THEN D."status" END)::text AS "Day27",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 28 THEN D."status" END)::text AS "Day28",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 29 THEN D."status" END)::text AS "Day29",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 30 THEN D."status" END)::text AS "Day30",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 31 THEN D."status" END)::text AS "Day31",

        COALESCE(
            SUM(
                CASE 
                    WHEN D."status" = 'Present' THEN 1
                    WHEN D."status" = 'Halfday' THEN 0.5
                    ELSE 0
                END
            ), 0
        )::numeric AS "TotalPresent",

        COALESCE(
            SUM(
                CASE 
                    WHEN D."status" = 'Absent' THEN 1
                    WHEN D."status" = 'Leave' THEN 1
                    WHEN D."status" = 'Halfday' THEN 0.5
                    ELSE 0
                END
            ), 0
        )::numeric AS "TotalAbsent"

    FROM public."tbl_StudentAttendanceMaster" M
    INNER JOIN public."tbl_StudentAttendanceDetails" D
        ON M."StudentattendanceMasterId" = D."StudentattendanceMasterId"
    INNER JOIN public."tbl_StudentAdmission" A
        ON A."Admno" = D."AdmissionNo"

    WHERE 
        M."branchId" = p_branchid
        AND M."AccYear" = p_accyear
        AND A."Admno" = p_admno
        AND EXTRACT(MONTH FROM M."date") = p_month

        -- ✅ USER FILTER ADDED
        AND (
            p_userid IS NULL
            OR p_userid = ''
            OR M."CreatedUser" = p_userid
        )

    GROUP BY 
        A."Admno",
        A."Name",
        A."Gender"

    ORDER BY 
        A."Admno",
        A."Gender",
        A."Name";

END;
$function$;



DROP FUNCTION IF EXISTS public.studentwise_attendance_report_bydate;

CREATE OR REPLACE FUNCTION public.studentwise_attendance_report_bydate(
    p_branchid integer,
    p_accyear character varying,
    p_admno character varying,
    p_date date,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "Gender" character varying,
    "Status" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        A."Admno",
        A."Name",
        A."Gender",
        D."status"::character varying AS "Status"
    FROM public."tbl_StudentAttendanceMaster" M
    INNER JOIN public."tbl_StudentAttendanceDetails" D
        ON M."StudentattendanceMasterId" = D."StudentattendanceMasterId"
    INNER JOIN public."tbl_StudentAdmission" A
        ON A."Admno" = D."AdmissionNo"
    WHERE 
        M."branchId" = p_branchid
        AND M."AccYear" = p_accyear
        AND A."Admno" = p_admno
        AND M."date" = p_date
        AND (p_userid IS NULL OR M."CreatedUser" = p_userid);
END;
$function$;


DROP FUNCTION IF EXISTS public.schoolwise_attendance_report;

CREATE OR REPLACE FUNCTION public.schoolwise_attendance_report(
    p_branchid integer,
    p_accyear character varying,
    p_date date,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE("TotalPresent" numeric, "TotalAbsent" numeric)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        COALESCE(
            SUM(
                CASE 
                    WHEN D."status" = 'Present' THEN 1
                    WHEN D."status" = 'Halfday' THEN 0.5
                    ELSE 0
                END
            ), 0
        )::numeric AS "TotalPresent",

        COALESCE(
            SUM(
                CASE 
                    WHEN D."status" = 'Absent' THEN 1
                    WHEN D."status" = 'Leave' THEN 1
                    WHEN D."status" = 'Halfday' THEN 0.5
                    ELSE 0
                END
            ), 0
        )::numeric AS "TotalAbsent"

    FROM public."tbl_StudentAttendanceMaster" M
    INNER JOIN public."tbl_StudentAttendanceDetails" D
        ON M."StudentattendanceMasterId" = D."StudentattendanceMasterId"
    WHERE 
        M."branchId" = p_branchid
        AND M."AccYear" = p_accyear
        AND M."date" = p_date
        AND (p_userid IS NULL OR M."CreatedUser" = p_userid);
END;
$function$;


DROP FUNCTION IF EXISTS public.classwise_attendance_report_byday;

CREATE OR REPLACE FUNCTION public.classwise_attendance_report_byday(
    p_branchid integer,
    p_accyear character varying,
    p_standardid numeric,
    p_divisionid numeric,
    p_date date,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "Gender" character varying,
    "Status" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        A."Admno",
        A."Name",
        A."Gender",
        D."status" AS "Status"
    FROM public."tbl_StudentAttendanceMaster" M
    INNER JOIN public."tbl_StudentAttendanceDetails" D
        ON M."StudentattendanceMasterId" = D."StudentattendanceMasterId"
    INNER JOIN public."tbl_StudentAdmission" A
        ON A."Admno" = D."AdmissionNo"
    WHERE 
        (p_branchid IS NULL OR M."branchId" = p_branchid)
        AND (p_accyear IS NULL OR M."AccYear" = p_accyear)
        AND (p_standardid IS NULL OR M."StandardId" = p_standardid)
        AND (p_divisionid IS NULL OR M."DivisionId" = p_divisionid)
        AND (p_date IS NULL OR M."date" = p_date)
        AND (p_userid IS NULL OR M."CreatedUser" = p_userid)
    ORDER BY A."Admno";
END;
$function$;

DROP FUNCTION IF EXISTS public.classwise_attendance_report_bymonth;

CREATE OR REPLACE FUNCTION public.classwise_attendance_report_bymonth(
    p_branchid integer,
    p_accyear character varying,
    p_standardid numeric,
    p_divisionid numeric,
    p_month integer,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "Gender" character varying,
    "Day1" text,
    "Day2" text,
    "Day3" text,
    "Day4" text,
    "Day5" text,
    "Day6" text,
    "Day7" text,
    "Day8" text,
    "Day9" text,
    "Day10" text,
    "Day11" text,
    "Day12" text,
    "Day13" text,
    "Day14" text,
    "Day15" text,
    "Day16" text,
    "Day17" text,
    "Day18" text,
    "Day19" text,
    "Day20" text,
    "Day21" text,
    "Day22" text,
    "Day23" text,
    "Day24" text,
    "Day25" text,
    "Day26" text,
    "Day27" text,
    "Day28" text,
    "Day29" text,
    "Day30" text,
    "Day31" text,
    "TotalAttendance" numeric,
    "TotalAbsent" numeric
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        A."Admno",
        A."Name",
        A."Gender",

        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 1 THEN D."status" END)::text AS "Day1",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 2 THEN D."status" END)::text AS "Day2",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 3 THEN D."status" END)::text AS "Day3",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 4 THEN D."status" END)::text AS "Day4",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 5 THEN D."status" END)::text AS "Day5",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 6 THEN D."status" END)::text AS "Day6",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 7 THEN D."status" END)::text AS "Day7",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 8 THEN D."status" END)::text AS "Day8",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 9 THEN D."status" END)::text AS "Day9",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 10 THEN D."status" END)::text AS "Day10",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 11 THEN D."status" END)::text AS "Day11",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 12 THEN D."status" END)::text AS "Day12",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 13 THEN D."status" END)::text AS "Day13",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 14 THEN D."status" END)::text AS "Day14",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 15 THEN D."status" END)::text AS "Day15",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 16 THEN D."status" END)::text AS "Day16",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 17 THEN D."status" END)::text AS "Day17",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 18 THEN D."status" END)::text AS "Day18",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 19 THEN D."status" END)::text AS "Day19",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 20 THEN D."status" END)::text AS "Day20",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 21 THEN D."status" END)::text AS "Day21",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 22 THEN D."status" END)::text AS "Day22",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 23 THEN D."status" END)::text AS "Day23",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 24 THEN D."status" END)::text AS "Day24",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 25 THEN D."status" END)::text AS "Day25",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 26 THEN D."status" END)::text AS "Day26",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 27 THEN D."status" END)::text AS "Day27",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 28 THEN D."status" END)::text AS "Day28",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 29 THEN D."status" END)::text AS "Day29",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 30 THEN D."status" END)::text AS "Day30",
        MAX(CASE WHEN EXTRACT(DAY FROM M."date") = 31 THEN D."status" END)::text AS "Day31",

        SUM(
            CASE 
                WHEN D."status" = 'Present' THEN 1
                WHEN D."status" = 'Halfday' THEN 0.5
                ELSE 0
            END
        )::numeric AS "TotalAttendance",

        SUM(
            CASE 
                WHEN D."status" IN ('Absent', 'Leave') THEN 1
                WHEN D."status" = 'Halfday' THEN 0.5
                ELSE 0
            END
        )::numeric AS "TotalAbsent"

    FROM public."tbl_StudentAttendanceMaster" M
    INNER JOIN public."tbl_StudentAttendanceDetails" D
        ON M."StudentattendanceMasterId" = D."StudentattendanceMasterId"
    INNER JOIN public."tbl_StudentAdmission" A
        ON A."Admno" = D."AdmissionNo"
    WHERE 
        M."branchId" = p_branchid
        AND M."AccYear" = p_accyear
        AND (p_standardid IS NULL OR M."StandardId" = p_standardid)
        AND (p_divisionid IS NULL OR M."DivisionId" = p_divisionid)
        AND (p_month IS NULL OR EXTRACT(MONTH FROM M."date") = p_month)
        AND (p_userid IS NULL OR M."CreatedUser" = p_userid)
    GROUP BY 
        A."Admno",
        A."Name",
        A."Gender"
    ORDER BY    
        A."Admno",
        A."Gender",
        A."Name";
END;
$function$;



DROP FUNCTION IF EXISTS public.get_full_student_report;

CREATE OR REPLACE FUNCTION public.get_full_student_report(
    p_admno character varying,
    p_accyear character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    admission_admno character varying,
    admission_admissionid integer,
    admission_accyear character varying,
    admission_sectionname character varying,
    admission_name character varying,
    admission_gender character varying,
    admission_aadharno character varying,
    admission_father character varying,
    admission_mother character varying,
    admission_guardian character varying,
    admission_relation character varying,
    admission_occupation character varying,
    admission_housename character varying,
    admission_street character varying,
    admission_place character varying,
    admission_post character varying,
    admission_nationality character varying,
    admission_state character varying,
    admission_district character varying,
    admission_landphone character varying,
    admission_mobile character varying,
    admission_email character varying,
    admission_pretcno character varying,
    admission_pretcdate timestamp without time zone,
    admission_pretcschool character varying,
    admission_doj timestamp without time zone,
    admission_dob timestamp without time zone,
    admission_bloodgroup character varying,
    admission_religion character varying,
    admission_category character varying,
    admission_caste character varying,
    admission_stdonadm character varying,
    admission_divonadm character varying,
    admission_madrassaadmno character varying,
    admission_madrassastd character varying,
    admission_madrassadiv character varying,
    admission_medium character varying,
    admission_firstlan character varying,
    admission_secondlan character varying,
    admission_mothertongue character varying,
    admission_deformity character varying,
    admission_identitymark1 character varying,
    admission_identitymark2 character varying,
    admission_consensiontype character varying,
    admission_relativestatus boolean,
    admission_busstatus boolean,
    admission_activestatus character varying,
    admission_vaccinationdate timestamp without time zone,
    admission_mothermobile character varying,
    admission_bankname character varying,
    admission_accountno character varying,
    admission_artsschool character varying,
    admission_artsdistrict character varying,
    admission_artsstate character varying,
    admission_artsnational character varying,
    admission_sportsschool character varying,
    admission_sportsdistrict character varying,
    admission_sportsstate character varying,
    admission_sportsnational character varying,
    admission_previousclass character varying,
    admission_dobinwords character varying,
    admission_placeofbirth character varying,
    admission_branchid character varying,
    admission_createddate timestamp without time zone,
    admission_createduser character varying,
    admission_modifieddate timestamp without time zone,
    admission_modifieduser character varying,
    busregister_busregisterid numeric,
    busregister_admno character varying,
    busregister_vehicle character varying,
    busregister_route character varying,
    busregister_boardingpoint character varying,
    busregister_doj timestamp without time zone,
    busregister_fare numeric,
    busregister_status boolean,
    busregister_accyear character varying,
    busregister_standard character varying,
    busregister_division character varying,
    busregister_branchid character varying,
    busregister_createddate timestamp without time zone,
    busregister_createduser character varying,
    busregister_modifieddate timestamp without time zone,
    busregister_modifieduser character varying,
    currentstatus_csid numeric,
    currentstatus_accyear character varying,
    currentstatus_admno character varying,
    currentstatus_standard character varying,
    currentstatus_division character varying,
    currentstatus_activestatus character varying,
    currentstatus_consensiontype character varying,
    currentstatus_branchid character varying,
    currentstatus_createddate timestamp without time zone,
    currentstatus_createduser character varying,
    currentstatus_modifieddate timestamp without time zone,
    currentstatus_modifieduser character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        -- Admission
        a."Admno",
        a."AdmissionId",
        a."AccYear",
        s."Section",
        a."Name",
        a."Gender",
        a."AadharNo",
        a."Father",
        a."Mother",
        a."Guardian",
        a."Relation",
        a."Occupation",
        a."HouseName",
        a."Street",
        a."PlaceId"::varchar,
        a."PostId"::varchar,
        a."NationalityId"::varchar,
        a."StateId"::varchar,
        a."DistrictId"::varchar,
        a."LandPhone",
        a."Mobile",
        a."Email",
        a."PreTcNo",
        a."PreTcDate"::timestamp,
        a."PretcSchool",
        a."DOJ"::timestamp,
        a."DOB"::timestamp,
        a."BloodGroup",
        a."ReligionId"::varchar,
        a."CategoryId"::varchar,
        a."CasteId"::varchar,
        a."StdIdonAdm"::varchar,
        a."DivIdonAdm"::varchar,
        a."MadrassaAdmNo",
        a."MadrassaStdid"::varchar,
        a."MadrassaDivId"::varchar,
        a."MediumId"::varchar,
        a."FirstLanId"::varchar,
        a."SecondLanId"::varchar,
        a."MotherTongueId"::varchar,
        a."Deformity",
        a."IdentityMark1",
        a."IdentityMark2",
        a."ConsessionTypeId"::varchar,
        a."RelativeStatus",
        a."BusStatus",
        a."ActiveStatus",
        a."VaccinationDate"::timestamp,
        a."MotherMobile",
        a."BankName",
        a."AccountNo",
        a."ArtsSchool",
        a."ArtsDistrict",
        a."ArtsState",
        a."ArtsNational",
        a."SportsSchool",
        a."SportsDistrict",
        a."SportsState",
        a."SportsNational",
        a."PreviousClass",
        a."DOBInWords",
        a."PlaceofBirth",
        a."branchId"::varchar,
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser",

        -- BusRegister
        br."BusRegisterId",
        br."AdmNo",
        br."VehicleId"::varchar,
        br."RouteId"::varchar,
        br."BoardingPointId"::varchar,
        br."DOJ"::timestamp,
        br."Fare",
        br."Status",
        br."AccYear",
        br."StandardId"::varchar,
        br."DivisionId"::varchar,
        br."branchId"::varchar,
        br."CreatedDate",
        br."CreatedUser",
        br."ModifiedDate",
        br."ModifiedUser",

        -- CurrentStatus
        cs."CSId",
        cs."AccYear",
        cs."Admno",
        cs."StandardId"::varchar,
        cs."DivisionId"::varchar,
        cs."ActiveStatus",
        cs."ConsessionTypeId"::varchar,
        cs."branchId"::varchar,
        cs."CreatedDate",
        cs."CreatedUser",
        cs."ModifiedDate",
        cs."ModifiedUser"

    FROM "tbl_CurrentStatus" cs
    LEFT JOIN "tbl_StudentAdmission" a
        ON a."Admno" = cs."Admno"
    LEFT JOIN "tbl_BusRegister" br
        ON br."AdmNo" = cs."Admno"
        AND br."AccYear" = cs."AccYear"
    LEFT JOIN "tbl_Section" s
        ON s."SectionId" = a."SectionId"

    WHERE cs."Admno" = p_admno
      AND cs."AccYear" = p_accyear
      AND (p_userid IS NULL OR cs."CreatedUser" = p_userid
           OR a."CreatedUser" = p_userid
           OR br."CreatedUser" = p_userid)

    ORDER BY
        a."AccYear",
        cs."StandardId",
        cs."DivisionId",
        a."Gender",
        a."Name";
END;
$function$;

DROP FUNCTION IF EXISTS public.get_student_report_by_filters;

CREATE OR REPLACE FUNCTION public.get_student_report_by_filters(
    p_accyear character varying,
    p_standard integer DEFAULT NULL::integer,
    p_division integer DEFAULT NULL::integer,
    p_gender character varying DEFAULT NULL::character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    accyear character varying,
    sectionname character varying,
    admno character varying,
    name character varying,
    gender character varying,
    father character varying,
    fatheriqamano character varying,
    fatherpassportno character varying,
    mother character varying,
    mothermobile character varying,
    motheriqamano character varying,
    motherpassportno character varying,
    dob timestamp without time zone,
    dobinwords character varying,
    age integer,
    placeofbirth character varying,
    guardian character varying,
    relation character varying,
    occupation character varying,
    housename character varying,
    place character varying,
    street character varying,
    nationality character varying,
    state character varying,
    district character varying,
    post character varying,
    landphone character varying,
    mobile character varying,
    email character varying,
    bloodgroup character varying,
    aadharno character varying,
    passportno character varying,
    passportexpiry timestamp without time zone,
    iqamano character varying,
    iqamaexpiry timestamp without time zone,
    currentstandard character varying,
    currentdivision character varying,
    religion character varying,
    religioncategory character varying,
    caste character varying,
    doj timestamp without time zone,
    admstandard character varying,
    admdivision character varying,
    medium character varying,
    firstlang character varying,
    secondlang character varying,
    mothertongue character varying,
    pretcno character varying,
    pretcdate timestamp without time zone,
    pretcschool character varying,
    previousclass character varying,
    madrassaadmno character varying,
    madrassastandard character varying,
    madrassadivision character varying,
    deformity character varying,
    identitymark1 character varying,
    identitymark2 character varying,
    consessiontype character varying,
    vaccinationdate timestamp without time zone,
    bankname character varying,
    accountno character varying,
    artsschool character varying,
    artsdistrict character varying,
    artsstate character varying,
    artsnational character varying,
    sportsschool character varying,
    sportsdistrict character varying,
    sportsstate character varying,
    sportsnational character varying,
    activestatus character varying,
    vehicleno character varying,
    route character varying,
    boardingpoint character varying,
    fare numeric,
    remark character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        cs."AccYear"::varchar,
        sec."Section"::varchar,
        a."Admno"::varchar,
        a."Name"::varchar,
        a."Gender"::varchar,
        a."Father"::varchar,
        a."FatherIqamaNo"::varchar,
        a."FatherPassportNumber"::varchar,
        a."Mother"::varchar,
        a."MotherMobile"::varchar,
        a."MotherIqamaNo"::varchar,
        a."MotherPassportNumber"::varchar,
        a."DOB"::timestamp,
        a."DOBInWords"::varchar,
        DATE_PART('year', AGE(NOW(), a."DOB"::timestamp))::integer,
        a."PlaceofBirth"::varchar,
        a."Guardian"::varchar,
        a."Relation"::varchar,
        a."Occupation"::varchar,
        a."HouseName"::varchar,
        p."Place"::varchar,
        a."Street"::varchar,
        n."Nationality"::varchar,
        s."State"::varchar,
        d."District"::varchar,
        po."Post"::varchar,
        a."LandPhone"::varchar,
        a."Mobile"::varchar,
        a."Email"::varchar,
        a."BloodGroup"::varchar,
        a."AadharNo"::varchar,
        a."PassportNo"::varchar,
        a."PassportExpiry"::timestamp,
        a."IqamaNo"::varchar,
        a."IqamaExpiry"::timestamp,
        std."Standard"::varchar,
        div."Division"::varchar,
        r."Religion"::varchar,
        rc."ReligionCategory"::varchar,
        c."Caste"::varchar,
        a."DOJ"::timestamp,
        astd."Standard"::varchar,
        adiv."Division"::varchar,
        m."Language"::varchar,
        fl."Language"::varchar,
        sl."Language"::varchar,
        mt."Language"::varchar,
        a."PreTcNo"::varchar,
        a."PreTcDate"::timestamp,
        a."PretcSchool"::varchar,
        a."PreviousClass"::varchar,
        a."MadrassaAdmNo"::varchar,
        ms."Standard"::varchar,
        md."Division"::varchar,
        a."Deformity"::varchar,
        a."IdentityMark1"::varchar,
        a."IdentityMark2"::varchar,
        ct."ConsessionType"::varchar,
        a."VaccinationDate"::timestamp,
        a."BankName"::varchar,
        a."AccountNo"::varchar,
        a."ArtsSchool"::varchar,
        a."ArtsDistrict"::varchar,
        a."ArtsState"::varchar,
        a."ArtsNational"::varchar,
        a."SportsSchool"::varchar,
        a."SportsDistrict"::varchar,
        a."SportsState"::varchar,
        a."SportsNational"::varchar,
        cs."ActiveStatus"::varchar,
        v."VehicleNo"::varchar,
        rt."Route"::varchar,
        bpl."Place"::varchar,
        br."Fare"::numeric,
        br."Remark"::varchar

    FROM "tbl_CurrentStatus" cs
    JOIN "tbl_StudentAdmission" a
        ON a."Admno" = cs."Admno"
    LEFT JOIN "tbl_BusRegister" br
        ON br."AdmNo" = cs."Admno"
       AND br."AccYear" = cs."AccYear"

    LEFT JOIN public."tbl_Standard" std ON std."StandardId" = cs."StandardId"
    LEFT JOIN public."tbl_Division" div ON div."DivisionId" = cs."DivisionId"

    LEFT JOIN public."tbl_Standard" astd ON astd."StandardId" = a."StdIdonAdm"
    LEFT JOIN public."tbl_Division" adiv ON adiv."DivisionId" = a."DivIdonAdm"

    LEFT JOIN public."tbl_Nationality" n ON n."NationalityId" = a."NationalityId"
    LEFT JOIN public."tbl_State" s ON s."StateId" = a."StateId"
    LEFT JOIN public."tbl_District" d ON d."DistrictId" = a."DistrictId"
    LEFT JOIN public."tbl_Place" p ON p."PlaceId" = a."PlaceId"
    LEFT JOIN public."tbl_Post" po ON po."PostId" = a."PostId"

    LEFT JOIN public."tbl_Religion" r ON r."ReligionId" = a."ReligionId"
    LEFT JOIN public."tbl_ReligionCategory" rc ON rc."ReligionCategoryId" = a."CategoryId"
    LEFT JOIN public."tbl_Caste" c ON c."CasteId" = a."CasteId"

    LEFT JOIN public."tbl_Section" sec ON sec."SectionId" = a."SectionId"
    LEFT JOIN public."tbl_Language" m ON m."LanguageId" = a."MediumId"
    LEFT JOIN public."tbl_Language" fl ON fl."LanguageId" = a."FirstLanId"
    LEFT JOIN public."tbl_Language" sl ON sl."LanguageId" = a."SecondLanId"
    LEFT JOIN public."tbl_Language" mt ON mt."LanguageId" = a."MotherTongueId"

    LEFT JOIN public."tbl_MadrassaStandard" ms ON ms."StandardId" = a."MadrassaStdid"
    LEFT JOIN public."tbl_MadrassaDivision" md ON md."DivisionId" = a."MadrassaDivId"

    LEFT JOIN public."tbl_ConsessionType" ct ON ct."ConsessionTypeId" = cs."ConsessionTypeId"
    LEFT JOIN public."tbl_VehicleRegister" v ON v."VehicleId" = br."VehicleId"
    LEFT JOIN public."tbl_Route" rt ON rt."RouteId" = br."RouteId"
    LEFT JOIN public."tbl_BoardingPoint" bp ON bp."BoardingPointId" = br."BoardingPointId"
    LEFT JOIN public."tbl_Place" bpl ON bpl."PlaceId" = bp."PlaceId"

    WHERE
        TRIM(cs."AccYear") = TRIM(p_accyear)
        AND (p_standard IS NULL OR cs."StandardId" = p_standard)
        AND (p_division IS NULL OR cs."DivisionId" = p_division)
        AND (p_gender IS NULL OR TRIM(a."Gender") = TRIM(p_gender))
        AND (p_userid IS NULL OR cs."CreatedUser" = p_userid)

    ORDER BY
        sec."SectionId",
        std."OrderNo",
        div."DivisionId",
        a."Gender",
        a."Name";
END;
$function$;

DROP FUNCTION IF EXISTS public.get_student_report_by_admission_filters;

CREATE OR REPLACE FUNCTION public.get_student_report_by_admission_filters(
    p_accyear character varying,
    p_stdonadm character varying,
    p_division character varying,
    p_gender character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    admission_admno character varying,
    admission_admissionid integer,
    admission_accyear character varying,
    admission_sectionname character varying,
    admission_name character varying,
    admission_gender character varying,
    admission_aadharno character varying,
    admission_father character varying,
    admission_mother character varying,
    admission_guardian character varying,
    admission_relation character varying,
    admission_occupation character varying,
    admission_housename character varying,
    admission_street character varying,
    admission_place character varying,
    admission_post character varying,
    admission_nationality character varying,
    admission_state character varying,
    admission_district character varying,
    admission_landphone character varying,
    admission_mobile character varying,
    admission_email character varying,
    admission_pretcno character varying,
    admission_pretcdate timestamp without time zone,
    admission_pretcschool character varying,
    admission_doj timestamp without time zone,
    admission_dob timestamp without time zone,
    admission_bloodgroup character varying,
    admission_religion character varying,
    admission_category character varying,
    admission_caste character varying,
    admission_stdonadm character varying,
    admission_divonadm character varying,
    admission_madrassaadmno character varying,
    admission_madrassastd character varying,
    admission_madrassadiv character varying,
    admission_medium character varying,
    admission_firstlan character varying,
    admission_secondlan character varying,
    admission_mothertongue character varying,
    admission_deformity character varying,
    admission_identitymark1 character varying,
    admission_identitymark2 character varying,
    admission_consessiontype character varying,
    admission_relativestatus boolean,
    admission_busstatus boolean,
    admission_activestatus character varying,
    admission_vaccinationdate timestamp without time zone,
    admission_mothermobile character varying,
    admission_bankname character varying,
    admission_accountno character varying,
    admission_artsschool character varying,
    admission_artsdistrict character varying,
    admission_artsstate character varying,
    admission_artsnational character varying,
    admission_sportsschool character varying,
    admission_sportsdistrict character varying,
    admission_sportsstate character varying,
    admission_sportsnational character varying,
    admission_previousclass character varying,
    admission_dobinwords character varying,
    admission_placeofbirth character varying,
    admission_branchid character varying,
    admission_createddate timestamp without time zone,
    admission_createduser character varying,
    admission_modifieddate timestamp without time zone,
    admission_modifieduser character varying,
    currentstatus_csid numeric,
    currentstatus_accyear character varying,
    currentstatus_admno character varying,
    currentstatus_standard character varying,
    currentstatus_division character varying,
    currentstatus_activestatus character varying,
    currentstatus_consessiontype character varying,
    currentstatus_branchid character varying,
    currentstatus_createddate timestamp without time zone,
    currentstatus_createduser character varying,
    currentstatus_modifieddate timestamp without time zone,
    currentstatus_modifieduser character varying,
    busregister_busregisterid numeric,
    busregister_admno character varying,
    busregister_vehicle character varying,
    busregister_route character varying,
    busregister_boardingpoint character varying,
    busregister_doj timestamp without time zone,
    busregister_fare numeric,
    busregister_remark character varying,
    busregister_status boolean,
    busregister_accyear character varying,
    busregister_standard character varying,
    busregister_division character varying,
    busregister_branchid character varying,
    busregister_createddate timestamp without time zone,
    busregister_createduser character varying,
    busregister_modifieddate timestamp without time zone,
    busregister_modifieduser character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT
        -- ADMISSION
        a."Admno",
        a."AdmissionId",
        a."AccYear",
        s."Section",
        a."Name",
        a."Gender",
        a."AadharNo",
        a."Father",
        a."Mother",
        a."Guardian",
        a."Relation",
        a."Occupation",
        a."HouseName",
        a."Street",
        a."PlaceId"::varchar,
        a."PostId"::varchar,
        a."NationalityId"::varchar,
        a."StateId"::varchar,
        a."DistrictId"::varchar,
        a."LandPhone",
        a."Mobile",
        a."Email",
        a."PreTcNo",
        a."PreTcDate"::timestamp,
        a."PretcSchool",
        a."DOJ"::timestamp,
        a."DOB"::timestamp,
        a."BloodGroup",
        a."ReligionId"::varchar,
        a."CategoryId"::varchar,
        a."CasteId"::varchar,
        a."StdIdonAdm"::varchar,
        a."DivIdonAdm"::varchar,
        a."MadrassaAdmNo",
        a."MadrassaStdid"::varchar,
        a."MadrassaDivId"::varchar,
        a."MediumId"::varchar,
        a."FirstLanId"::varchar,
        a."SecondLanId"::varchar,
        a."MotherTongueId"::varchar,
        a."Deformity",
        a."IdentityMark1",
        a."IdentityMark2",
        a."ConsessionTypeId"::varchar,
        a."RelativeStatus",
        a."BusStatus",
        a."ActiveStatus",
        a."VaccinationDate"::timestamp,
        a."MotherMobile",
        a."BankName",
        a."AccountNo",
        a."ArtsSchool",
        a."ArtsDistrict",
        a."ArtsState",
        a."ArtsNational",
        a."SportsSchool",
        a."SportsDistrict",
        a."SportsState",
        a."SportsNational",
        a."PreviousClass",
        a."DOBInWords",
        a."PlaceofBirth",
        a."branchId"::varchar,
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser",

        -- CURRENT STATUS
        cs."CSId",
        cs."AccYear",
        cs."Admno",
        cs."StandardId"::varchar,
        cs."DivisionId"::varchar,
        cs."ActiveStatus",
        cs."ConsessionTypeId"::varchar,
        cs."branchId"::varchar,
        cs."CreatedDate",
        cs."CreatedUser",
        cs."ModifiedDate",
        cs."ModifiedUser",

        -- BUS
        br."BusRegisterId",
        br."AdmNo",
        br."VehicleId"::varchar,
        br."RouteId"::varchar,
        br."BoardingPointId"::varchar,
        br."DOJ"::timestamp,
        br."Fare",
        br."Remark",
        br."Status",
        br."AccYear",
        br."StandardId"::varchar,
        br."DivisionId"::varchar,
        br."branchId"::varchar,
        br."CreatedDate",
        br."CreatedUser",
        br."ModifiedDate",
        br."ModifiedUser"

    FROM "tbl_StudentAdmission" a
    LEFT JOIN "tbl_CurrentStatus" cs
        ON cs."Admno" = a."Admno"
    LEFT JOIN "tbl_BusRegister" br
        ON br."AdmNo" = a."Admno"
       AND br."AccYear" = a."AccYear"
    LEFT JOIN "tbl_Section" s
        ON s."SectionId" = a."SectionId"

    WHERE a."AccYear" = p_accyear
      AND a."StdIdonAdm"::varchar = p_stdonadm
      AND a."DivIdonAdm"::varchar = p_division
      AND a."Gender" = p_gender
      AND (
            p_userid IS NULL 
            OR a."CreatedUser" = p_userid
            OR cs."CreatedUser" = p_userid
            OR br."CreatedUser" = p_userid
          )

    ORDER BY
        a."AccYear",
        a."StdIdonAdm",
        a."DivIdonAdm",
        a."Gender",
        a."Name";
END;
$function$;

DROP FUNCTION IF EXISTS public.get_employees_by_filter;

CREATE OR REPLACE FUNCTION public.get_employees_by_filter(
    p_branchid integer,
    p_employeecategory character varying,
    p_designationname character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "employeeId" bigint,
    "employeeName" character varying,
    "designationId" character varying,
    dob date,
    "maritalStatus" character varying,
    gender character varying,
    qualification character varying,
    address character varying,
    "phoneNo" character varying,
    "mobileNo" character varying,
    email character varying,
    "joiningDate" date,
    "terminationDate" date,
    active boolean,
    narration character varying,
    "bloodGroup" character varying,
    "employeeCode" character varying,
    "voucherNo" character varying,
    "suffixPrefixId" character varying,
    "EmployeeCategoryId" character varying,
    "Guardian" character varying,
    "Relation" character varying,
    "Remark" character varying,
    "BankName" character varying,
    "BranchName" character varying,
    "AccountNo" character varying,
    "IFSCCode" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying,
    "designationName" character varying,
    "EmployeeCategory" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN
    RETURN QUERY
    SELECT 
        e."employeeId",
        e."employeeName",
        e."designationId"::varchar,
        e."dob",
        e."maritalStatus",
        e."gender",
        e."qualification",
        e."address",
        e."phoneNo",
        e."mobileNo",
        e."email",
        e."joiningDate",
        e."terminationDate",
        e."active",
        e."narration",
        e."bloodGroup",
        e."employeeCode",
        e."voucherNo",
        e."suffixPrefixId",
        e."EmployeeCategoryId"::varchar,
        e."Guardian",
        e."Relation",
        e."Remark",
        e."BankName",
        e."BranchName",
        e."AccountNo",
        e."IFSCCode",
        e."branchId",
        e."CreatedDate",
        e."CreatedUser",
        e."ModifiedDate",
        e."ModifiedUser",
        d."designationName",
        c."EmployeeCategory"

    FROM public."tbl_Employee" e
    JOIN public."tbl_Designation" d
        ON e."designationId"::integer = d."designationId"
    JOIN public."tbl_EmployeeCategory" c
        ON e."EmployeeCategoryId" = c."EmployeeCategoryId"

    WHERE e."branchId" = p_branchid
      AND (p_employeecategory IS NULL 
           OR c."EmployeeCategory" = p_employeecategory)
      AND (p_designationname IS NULL 
           OR d."designationName" = p_designationname)
      AND (p_userid IS NULL 
           OR e."CreatedUser" = p_userid)

    ORDER BY
        c."EmployeeCategory",
        d."designationName",
        e."gender",
        e."employeeName";
END;
$function$;


DROP FUNCTION IF EXISTS public.classwise_marklist_withtermtype_subject;

CREATE OR REPLACE FUNCTION public.classwise_marklist_withtermtype_subject(
    p_branchid integer,
    p_accyear character varying,
    p_standardid integer DEFAULT NULL::integer,
    p_divisionid integer DEFAULT NULL::integer,
    p_examterm character varying DEFAULT NULL::character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "TE" text,
    "CE" text,
    "GRADE" text,
    "Absent" text,
    "Status" text,
    "Narration" text,
    "Admno" text,
    "Name" text,
    "Gender" text,
    "SubjectName" text
)
LANGUAGE sql
AS $function$

SELECT 
    d."TE"::text,
    d."CE"::text,
    d."GRADE"::text,
    d."Absent"::text,
    d."Status"::text,
    d."Narration"::text,
    a."Admno"::text,
    a."Name"::text,
    a."Gender"::text,
    s."SubjectName"::text

FROM public."tbl_ExamMarkEntryMaster" m

JOIN public."tbl_ExamMarkEntryDetails" d
    ON d."MarkEntryId" = m."MarkEntryId"

JOIN public."tbl_Subject" s
    ON m."SubjectId" = s."SubjectId"

JOIN public."tbl_StudentAdmission" a
    ON a."Admno" = d."Admno"

JOIN public."tbl_ExamTerm" e
    ON e."ExamTermId" = m."ExamTermId"

WHERE d."branchId" = p_branchid
  AND m."AccYear" = p_accyear
  AND (p_standardid IS NULL OR m."StandardId" = p_standardid)
  AND (p_divisionid IS NULL OR m."DivisionId" = p_divisionid)
  AND (p_examterm IS NULL OR e."ExamTermName" = p_examterm)
  AND (p_userid IS NULL OR m."CreatedUser" = p_userid)

ORDER BY
    m."AccYear",
    m."StandardId",
    m."DivisionId",
    a."Gender",
    a."Name";

$function$;

DROP FUNCTION IF EXISTS public.classwise_marklist_with_termtype;

CREATE OR REPLACE FUNCTION public.classwise_marklist_with_termtype(
    p_branchid integer,
    p_accyear character varying,
    p_standardid integer DEFAULT NULL::integer,
    p_divisionid integer DEFAULT NULL::integer,
    p_examtermid integer DEFAULT NULL::integer,
    p_examtypeid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "TE" character varying,
    "CE" character varying,
    "GRADE" character varying,
    "Absent" character varying,
    "Status" boolean,
    "Narration" character varying,
    "Admno" character varying,
    "Name" character varying,
    "Gender" character varying,
    "SubjectName" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

RETURN QUERY

SELECT 
    d."TE"::varchar,
    d."CE"::varchar,
    d."GRADE"::varchar,
    d."Absent"::varchar,
    d."Status",
    d."Narration",
    a."Admno",
    a."Name",
    a."Gender",
    s."SubjectName"

FROM public."tbl_ExamMarkEntryMaster" m

JOIN public."tbl_ExamMarkEntryDetails" d
    ON d."MarkEntryId" = m."MarkEntryId"

JOIN public."tbl_Subject" s
    ON s."SubjectId" = m."SubjectId"

JOIN public."tbl_StudentAdmission" a
    ON a."Admno" = d."Admno"

JOIN public."tbl_ExamTerm" t
    ON m."ExamTermId" = t."ExamTermId"

JOIN public."tbl_ExamType" p
    ON m."ExamTypeId" = p."ExamTypeId"

WHERE d."branchId" = p_branchid
  AND m."AccYear" = p_accyear

  AND (p_standardid IS NULL OR m."StandardId" = p_standardid)
  AND (p_divisionid IS NULL OR m."DivisionId" = p_divisionid)
  AND (p_examtermid IS NULL OR m."ExamTermId" = p_examtermid)
  AND (p_examtypeid IS NULL OR m."ExamTypeId" = p_examtypeid)

  AND (p_userid IS NULL OR m."CreatedUser" = p_userid)

ORDER BY
    m."AccYear",
    m."StandardId",
    m."DivisionId",
    a."Gender",
    a."Name",
    s."SubjectName";

END;
$function$;


DROP FUNCTION IF EXISTS public.studentwise_marklist_term_type;

CREATE OR REPLACE FUNCTION public.studentwise_marklist_term_type(
    p_branchid integer,
    p_accyear character varying,
    p_examtermid integer DEFAULT NULL::integer,
    p_examtypeid integer DEFAULT NULL::integer,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "Gender" character varying,
    "Guardian" character varying,
    "HouseName" character varying,
    "SubjectName" character varying,
    "TE" character varying,
    "CE" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

RETURN QUERY

SELECT 
    a."Admno",
    a."Name",
    a."Gender",
    a."Guardian",
    a."HouseName",
    s."SubjectName",
    d."TE"::varchar,
    d."CE"::varchar

FROM public."tbl_StudentAdmission" a

JOIN public."tbl_ExamMarkEntryDetails" d
    ON d."Admno" = a."Admno"

JOIN public."tbl_ExamMarkEntryMaster" m
    ON m."MarkEntryId" = d."MarkEntryId"

JOIN public."tbl_Subject" s
    ON s."SubjectId" = m."SubjectId"

JOIN public."tbl_ExamTerm" e
    ON e."ExamTermId" = m."ExamTermId"

JOIN public."tbl_ExamType" t
    ON t."ExamTypeId" = m."ExamTypeId"

WHERE 
    d."branchId" = p_branchid
    AND a."AccYear" = p_accyear
    AND m."AccYear" = p_accyear

    AND (p_examtermid IS NULL OR m."ExamTermId" = p_examtermid)
    AND (p_examtypeid IS NULL OR m."ExamTypeId" = p_examtypeid)

    AND (p_userid IS NULL OR m."CreatedUser" = p_userid)

ORDER BY 
    m."AccYear",
    m."StandardId",
    m."DivisionId",
    a."Gender",
    a."Name",
    s."SubjectName";

END;
$function$;


DROP FUNCTION IF EXISTS public.get_exam_mark_report_single_student;

CREATE OR REPLACE FUNCTION public.get_exam_mark_report_single_student(
    p_branchid integer,
    p_accyear character varying,
    p_standardid integer,
    p_divisionid integer,
    p_examtermid integer,
    p_admno character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "TE" character varying,
    "CE" character varying,
    "GRADE" character varying,
    "Absent" character varying,
    "Status" character varying,
    "Narration" text,
    "Name" character varying,
    "Gender" character varying,
    "SubjectName" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

RETURN QUERY

SELECT 
    a."Admno"::varchar,
    d."TE"::varchar,
    d."CE"::varchar,
    d."GRADE"::varchar,
    d."Absent"::varchar,
    d."Status"::varchar,
    d."Narration"::text,
    a."Name"::varchar,
    a."Gender"::varchar,
    s."SubjectName"::varchar

FROM public."tbl_ExamMarkEntryMaster" m

JOIN public."tbl_ExamMarkEntryDetails" d
    ON d."MarkEntryId" = m."MarkEntryId"

JOIN public."tbl_Subject" s
    ON m."SubjectId" = s."SubjectId"

JOIN public."tbl_StudentAdmission" a
    ON a."Admno" = d."Admno"

WHERE d."branchId" = p_branchid
  AND m."AccYear" = p_accyear
  AND m."StandardId" = p_standardid
  AND m."DivisionId" = p_divisionid
  AND m."ExamTermId" = p_examtermid
  AND a."Admno" = p_admno

  AND (p_userid IS NULL OR m."CreatedUser" = p_userid)

ORDER BY
    s."SubjectName";

END;
$function$;

DROP FUNCTION IF EXISTS public.get_paginated_classdiary;

CREATE OR REPLACE FUNCTION public.get_paginated_classdiary(
    p_branchid integer,
    p_accyear character varying,
    p_admno character varying,
    p_diarydate date DEFAULT NULL::date,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "diaryId" bigint,
    "AccYear" character varying,
    "StandardId" integer,
    "DivisionId" integer,
    "SubjectId" integer,
    "EmployeeId" character varying,
    "diaryType" character varying,
    "diaryTitle" character varying,
    "Description" text,
    "diaryDate" date,
    "dueDate" date,
    "isActive" boolean,
    "isFavourite" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifedDate" timestamp without time zone,
    "ModifedUser" character varying,
    files json,
    "Admno" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT c.*, a."Admno"
    FROM "tbl_ClassDiary" c
    JOIN "tbl_StudentAdmission" a
        ON a."AccYear" = c."AccYear"

    WHERE c."branchId" = p_branchid
      AND c."AccYear" = p_accyear
      AND a."Admno" = p_admno
      AND (p_diarydate IS NULL OR c."diaryDate" = p_diarydate)
      AND (p_userid IS NULL OR c."CreatedUser" = p_userid)

    ORDER BY c."diaryDate" DESC;

END;
$function$;

DROP FUNCTION IF EXISTS public.class_strength_report;

CREATE OR REPLACE FUNCTION public.class_strength_report(
    p_accyear character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Standard" character varying,
    "Division" character varying,
    "Boys" bigint,
    "Girls" bigint,
    "Total" bigint
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        s."Standard",
        d."Division",

        COUNT(CASE 
            WHEN a."Gender" ILIKE 'boy' THEN 1 
        END) AS "Boys",

        COUNT(CASE 
            WHEN a."Gender" ILIKE 'girl' THEN 1 
        END) AS "Girls",

        COUNT(*) AS "Total"

    FROM public."tbl_CurrentStatus" c

    JOIN public."tbl_StudentAdmission" a
        ON a."Admno" = c."Admno"
        AND a."AccYear" = c."AccYear"

    JOIN public."tbl_Standard" s
        ON s."StandardId" = c."StandardId"

    JOIN public."tbl_Division" d
        ON d."DivisionId" = c."DivisionId"

    WHERE c."AccYear" = p_accyear

      AND (p_userid IS NULL OR c."CreatedUser" = p_userid)

    GROUP BY 
        s."Standard",
        d."Division"

    ORDER BY 
        s."Standard",
        d."Division";

END;
$function$;

DROP FUNCTION IF EXISTS public.subject_wise_exam_report;

CREATE OR REPLACE FUNCTION public.subject_wise_exam_report(
    p_accyear character varying DEFAULT NULL::character varying,
    p_standardid numeric DEFAULT NULL::numeric,
    p_divisionid numeric DEFAULT NULL::numeric,
    p_examtermid numeric DEFAULT NULL::numeric,
    p_examtypeid numeric DEFAULT NULL::numeric,
    p_subjectid numeric DEFAULT NULL::numeric,
    p_gender character varying DEFAULT NULL::character varying,
    p_name character varying DEFAULT NULL::character varying,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "MARK" character varying,
    "GRADE" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT 
        C."Admno",
        A."Name",

        CASE 
            WHEN D."Absent" = 'A' THEN 'A'
            ELSE (
                COALESCE(D."TE",'0')::numeric 
                + COALESCE(D."CE",'0')::numeric
            )::varchar
        END AS "MARK",

        COALESCE(D."GRADE", 'Nil')::varchar AS "GRADE"

    FROM "tbl_StudentAdmission" A
    JOIN "tbl_CurrentStatus" C 
        ON C."Admno" = A."Admno"

    JOIN "tbl_ExamMarkEntryMaster" M
        ON M."AccYear" = C."AccYear"
        AND M."StandardId" = C."StandardId"
        AND M."DivisionId" = C."DivisionId"
        AND M."ExamTermId" = p_examtermid
        AND M."ExamTypeId" = p_examtypeid
        AND M."SubjectId" = p_subjectid

    LEFT JOIN "tbl_ExamMarkEntryDetails" D
        ON D."MarkEntryId" = M."MarkEntryId"
        AND D."Admno" = C."Admno"

    WHERE 
        C."ActiveStatus" = 'Tc Not Issued'
        AND (p_accyear IS NULL OR C."AccYear" = p_accyear)
        AND (p_standardid IS NULL OR C."StandardId" = p_standardid)
        AND (p_divisionid IS NULL OR C."DivisionId" = p_divisionid)
        AND (p_gender IS NULL OR A."Gender" = p_gender)
        AND (p_name IS NULL OR A."Name" ILIKE '%' || p_name || '%')
        AND (p_userid IS NULL OR M."CreatedUser" = p_userid)

    ORDER BY
        CASE WHEN p_accyear IS NOT NULL THEN C."AccYear" END,
        CASE WHEN p_standardid IS NOT NULL THEN C."StandardId" END,
        CASE WHEN p_divisionid IS NOT NULL THEN C."DivisionId" END,
        CASE WHEN p_gender IS NOT NULL THEN A."Gender" END,
        CASE WHEN p_name IS NOT NULL THEN A."Name" END;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_all_financial_years;

CREATE OR REPLACE FUNCTION public.get_all_financial_years(
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE(
    "yearId" bigint,
    "fromDate" timestamp without time zone,
    "toDate" timestamp without time zone,
    closed boolean,
    "CreatedUser" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY
    SELECT
        fy."yearId",
        fy."fromDate",
        fy."toDate",
        fy.closed,
        fy."CreatedUser"
    FROM public."tbl_FinancialYear" fy

    WHERE (p_userid IS NULL OR fy."CreatedUser" = p_userid)

    ORDER BY fy."fromDate" DESC;

END;
$function$;




commit;