begin;
CREATE OR REPLACE FUNCTION public.insert_library_category(
    "CategoryId" bigint,
    "CategoryName" character varying,
    "Narration" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    INSERT INTO public."tbl_LibraryCategory"
    (
        "CategoryId",
        "CategoryName",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "CategoryId",
        "CategoryName",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

END;
$function$;




DROP FUNCTION IF EXISTS public.update_library_category CASCADE;

CREATE OR REPLACE FUNCTION public.update_library_category(
    "CategoryId" bigint,
    "CategoryName" character varying,
    "Narration" character varying,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    UPDATE public."tbl_LibraryCategory" lc
    SET
        "CategoryName" = update_library_category."CategoryName",
        "Narration" = update_library_category."Narration",
        "branchId" = update_library_category."branchId",
        "ModifiedDate" = update_library_category."ModifiedDate",
        "ModifiedUser" = update_library_category."ModifiedUser"
    WHERE lc."CategoryId" = update_library_category."CategoryId";

END;
$function$;


CREATE OR REPLACE FUNCTION public.get_library_category_by_id(
    p_categoryid bigint
)
RETURNS TABLE
(
    "CategoryId" bigint,
    "CategoryName" character varying,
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
        lc."CategoryId",
        lc."CategoryName",
        lc."Narration",
        lc."branchId",
        lc."CreatedDate",
        lc."CreatedUser",
        lc."ModifiedDate",
        lc."ModifiedUser"
    FROM public."tbl_LibraryCategory" lc
    WHERE lc."CategoryId" = p_categoryid;

END;
$function$;


CREATE OR REPLACE FUNCTION public.get_all_library_category(
    p_branchid integer DEFAULT NULL,
    p_createduser character varying DEFAULT NULL
)
RETURNS TABLE
(
    "CategoryId" bigint,
    "CategoryName" character varying,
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
        lc."CategoryId",
        lc."CategoryName",
        lc."Narration",
        lc."branchId",
        lc."CreatedDate",
        lc."CreatedUser",
        lc."ModifiedDate",
        lc."ModifiedUser"
    FROM public."tbl_LibraryCategory" lc
    WHERE
        (p_branchid IS NULL OR lc."branchId" = p_branchid)
        AND
        (p_createduser IS NULL OR lc."CreatedUser" = p_createduser)
    ORDER BY lc."CategoryId" DESC;

END;
$function$;



CREATE OR REPLACE FUNCTION public.delete_library_category(
    p_categoryid bigint
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    DELETE FROM public."tbl_LibraryCategory"
    WHERE "CategoryId" = p_categoryid;

END;
$function$;


CREATE OR REPLACE FUNCTION public.insert_library_books(
    "BookId" bigint,
    "BookCode" character varying,
    "BookTitle" character varying,
    "AuthorId" numeric,
    "JointAuthors" character varying,
    "LanguageId" numeric,
    "CategoryId" integer,
    "PurchaseRate" numeric,
    "ISBN" character varying,
    "Volume" character varying,
    "Edition" character varying,
    "ClassNo" character varying,
    "PublisherId" character varying,
    "CD" character varying,
    "PublishingYear" character varying,
    "Reference" character varying,
    "NoofCopies" integer,
    "RackPositiion" character varying,
    "Remarks" character varying,
    "ActiveStatus" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    INSERT INTO public."tbl_LibraryBooks"
    (
        "BookId",
        "BookCode",
        "BookTitle",
        "AuthorId",
        "JointAuthors",
        "LanguageId",
        "CategoryId",
        "PurchaseRate",
        "ISBN",
        "Volume",
        "Edition",
        "ClassNo",
        "PublisherId",
        "CD",
        "PublishingYear",
        "Reference",
        "NoofCopies",
        "RackPositiion",
        "Remarks",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "BookId",
        "BookCode",
        "BookTitle",
        "AuthorId",
        "JointAuthors",
        "LanguageId",
        "CategoryId",
        "PurchaseRate",
        "ISBN",
        "Volume",
        "Edition",
        "ClassNo",
        "PublisherId",
        "CD",
        "PublishingYear",
        "Reference",
        "NoofCopies",
        "RackPositiion",
        "Remarks",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

END;
$function$;


DROP FUNCTION IF EXISTS public.insert_library_books_details CASCADE;

CREATE OR REPLACE FUNCTION public.insert_library_books_details(
    p_bookdetails jsonb
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    INSERT INTO public."tbl_LibraryBooksDetails"
    (
        "BookDetailsId",
        "BookNo",
        "BookId",
        "IssuedStatus",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser",
        "ModifiedDate",
        "ModifiedUser"
    )
    SELECT
        (x ->> 'BookDetailsId')::bigint,
        (x ->> 'BookNo')::character varying,
        (x ->> 'BookId')::integer,
        (x ->> 'IssuedStatus')::boolean,
        (x ->> 'ActiveStatus')::boolean,
        (x ->> 'branchId')::integer,
        (x ->> 'CreatedDate')::timestamp,
        (x ->> 'CreatedUser')::character varying,
        (x ->> 'ModifiedDate')::timestamp,
        (x ->> 'ModifiedUser')::character varying
    FROM jsonb_array_elements(p_bookdetails) AS x;

END;
$function$;



CREATE OR REPLACE FUNCTION public.update_library_books(
    "BookId" bigint,
    "BookCode" character varying,
    "BookTitle" character varying,
    "AuthorId" numeric,
    "JointAuthors" character varying,
    "LanguageId" numeric,
    "CategoryId" integer,
    "PurchaseRate" numeric,
    "ISBN" character varying,
    "Volume" character varying,
    "Edition" character varying,
    "ClassNo" character varying,
    "PublisherId" character varying,
    "CD" character varying,
    "PublishingYear" character varying,
    "Reference" character varying,
    "NoofCopies" integer,
    "RackPositiion" character varying,
    "Remarks" character varying,
    "ActiveStatus" boolean,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    UPDATE public."tbl_LibraryBooks" lb
    SET
        "BookCode"       = update_library_books."BookCode",
        "BookTitle"      = update_library_books."BookTitle",
        "AuthorId"       = update_library_books."AuthorId",
        "JointAuthors"   = update_library_books."JointAuthors",
        "LanguageId"     = update_library_books."LanguageId",
        "CategoryId"     = update_library_books."CategoryId",
        "PurchaseRate"   = update_library_books."PurchaseRate",
        "ISBN"           = update_library_books."ISBN",
        "Volume"         = update_library_books."Volume",
        "Edition"        = update_library_books."Edition",
        "ClassNo"        = update_library_books."ClassNo",
        "PublisherId"    = update_library_books."PublisherId",
        "CD"             = update_library_books."CD",
        "PublishingYear" = update_library_books."PublishingYear",
        "Reference"      = update_library_books."Reference",
        "NoofCopies"     = update_library_books."NoofCopies",
        "RackPositiion"  = update_library_books."RackPositiion",
        "Remarks"        = update_library_books."Remarks",
        "ActiveStatus"   = update_library_books."ActiveStatus",
        "branchId"       = update_library_books."branchId",
        "ModifiedDate"   = update_library_books."ModifiedDate",
        "ModifiedUser"   = update_library_books."ModifiedUser"
    WHERE lb."BookId" = update_library_books."BookId";

END;
$function$;



CREATE OR REPLACE FUNCTION public.delete_library_books_details_by_bookid(
    p_bookid bigint
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    DELETE FROM public."tbl_LibraryBooksDetails"
    WHERE "BookId" = p_bookid;

END;
$function$;




CREATE OR REPLACE FUNCTION public.get_all_library_books(p_branchid integer DEFAULT NULL::integer, p_userid character varying DEFAULT NULL::character varying)
 RETURNS TABLE("BookId" bigint, "BookCode" character varying, "BookTitle" character varying, "AuthorId" numeric, "JointAuthors" character varying, "LanguageId" numeric, "CategoryId" integer, "PurchaseRate" numeric, "ISBN" character varying, "Volume" character varying, "Edition" character varying, "ClassNo" character varying, "PublisherId" character varying, "CD" character varying, "PublishingYear" character varying, "Reference" character varying, "NoofCopies" integer, "RackPositiion" character varying, "Remarks" character varying, "ActiveStatus" boolean, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        lb."BookId",
        lb."BookCode",
        lb."BookTitle",
        lb."AuthorId",
        lb."JointAuthors",
        lb."LanguageId",
        lb."CategoryId",
        lb."PurchaseRate",
        lb."ISBN",
        lb."Volume",
        lb."Edition",
        lb."ClassNo",
        lb."PublisherId",
        lb."CD",
        lb."PublishingYear",
        lb."Reference",
        lb."NoofCopies",
        lb."RackPositiion",
        lb."Remarks",
        lb."ActiveStatus",
        lb."branchId",
        lb."CreatedDate",
        lb."CreatedUser",
        lb."ModifiedDate",
        lb."ModifiedUser"

    FROM public."tbl_LibraryBooks" lb

    WHERE
        (
            p_branchid IS NULL
            OR
            lb."branchId" = p_branchid
        )
        AND
        (
            p_userid IS NULL
            OR
            lb."CreatedUser" = p_userid
        )

    ORDER BY lb."BookId" DESC;

END;
$function$;



CREATE OR REPLACE FUNCTION public.get_library_books_by_id(p_bookid bigint)
 RETURNS TABLE("BookId" bigint, "BookCode" character varying, "BookTitle" character varying, "AuthorId" numeric, "JointAuthors" character varying, "LanguageId" numeric, "CategoryId" integer, "PurchaseRate" numeric, "ISBN" character varying, "Volume" character varying, "Edition" character varying, "ClassNo" character varying, "PublisherId" character varying, "CD" character varying, "PublishingYear" character varying, "Reference" character varying, "NoofCopies" integer, "RackPositiion" character varying, "Remarks" character varying, "ActiveStatus" boolean, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        lb."BookId",
        lb."BookCode",
        lb."BookTitle",
        lb."AuthorId",
        lb."JointAuthors",
        lb."LanguageId",
        lb."CategoryId",
        lb."PurchaseRate",
        lb."ISBN",
        lb."Volume",
        lb."Edition",
        lb."ClassNo",
        lb."PublisherId",
        lb."CD",
        lb."PublishingYear",
        lb."Reference",
        lb."NoofCopies",
        lb."RackPositiion",
        lb."Remarks",
        lb."ActiveStatus",
        lb."branchId",
        lb."CreatedDate",
        lb."CreatedUser",
        lb."ModifiedDate",
        lb."ModifiedUser"
    FROM public."tbl_LibraryBooks" lb
    WHERE lb."BookId" = p_bookid;

END;
$function$;



CREATE OR REPLACE FUNCTION public.get_library_books_details_by_bookid(p_bookid bigint)
 RETURNS TABLE("BookDetailsId" bigint, "BookNo" character varying, "BookId" integer, "IssuedStatus" boolean, "ActiveStatus" boolean, "branchId" integer, "CreatedDate" timestamp without time zone, "CreatedUser" character varying, "ModifiedDate" timestamp without time zone, "ModifiedUser" character varying)
 LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        bd."BookDetailsId",
        bd."BookNo",
        bd."BookId",
        bd."IssuedStatus",
        bd."ActiveStatus",
        bd."branchId",
        bd."CreatedDate",
        bd."CreatedUser",
        bd."ModifiedDate",
        bd."ModifiedUser"
    FROM public."tbl_LibraryBooksDetails" bd
    WHERE bd."BookId" = p_bookid
    ORDER BY bd."BookDetailsId";

END;
$function$;


CREATE OR REPLACE FUNCTION public.delete_library_books_details_by_bookid(p_bookid bigint)
 RETURNS void
 LANGUAGE plpgsql
AS $function$
BEGIN

    DELETE FROM public."tbl_LibraryBooksDetails"
    WHERE "BookId" = p_bookid;

END;
$function$;


CREATE OR REPLACE FUNCTION public.delete_library_books(p_bookid bigint)
 RETURNS void
 LANGUAGE plpgsql
AS $function$
BEGIN

    -- Delete Child Records First
    DELETE FROM public."tbl_LibraryBooksDetails"
    WHERE "BookId" = p_bookid;

    -- Delete Master Record
    DELETE FROM public."tbl_LibraryBooks"
    WHERE "BookId" = p_bookid;

END;
$function$;


CREATE OR REPLACE FUNCTION public.insert_library_author(
    "AuthorId" bigint,
    "AuthorName" character varying,
    "Narration" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    INSERT INTO public."tbl_LibraryAuthor"
    (
        "AuthorId",
        "AuthorName",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "AuthorId",
        "AuthorName",
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

END;
$function$;



DROP FUNCTION IF EXISTS public.update_library_author CASCADE;

CREATE OR REPLACE FUNCTION public.update_library_author(
    "AuthorId" bigint,
    "AuthorName" character varying,
    "Narration" character varying,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    UPDATE public."tbl_LibraryAuthor" a
    SET
        "AuthorName" = update_library_author."AuthorName",
        "Narration" = update_library_author."Narration",
        "branchId" = update_library_author."branchId",
        "ModifiedDate" = update_library_author."ModifiedDate",
        "ModifiedUser" = update_library_author."ModifiedUser"
    WHERE a."AuthorId" = update_library_author."AuthorId";

END;
$function$;




DROP FUNCTION IF EXISTS public.get_library_author_by_id CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_author_by_id(
    p_authorid bigint
)
RETURNS TABLE
(
    "AuthorId" bigint,
    "AuthorName" character varying,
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
        a."AuthorId",
        a."AuthorName",
        a."Narration",
        a."branchId",
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser"
    FROM public."tbl_LibraryAuthor" a
    WHERE a."AuthorId" = p_authorid;

END;
$function$;



DROP FUNCTION IF EXISTS public.get_all_library_author CASCADE;

CREATE OR REPLACE FUNCTION public.get_all_library_author(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE
(
    "AuthorId" bigint,
    "AuthorName" character varying,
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
        a."AuthorId",
        a."AuthorName",
        a."Narration",
        a."branchId",
        a."CreatedDate",
        a."CreatedUser",
        a."ModifiedDate",
        a."ModifiedUser"

    FROM public."tbl_LibraryAuthor" a

    WHERE
        (
            p_branchid IS NULL
            OR
            a."branchId" = p_branchid
        )
        AND
        (
            p_userid IS NULL
            OR
            a."CreatedUser" = p_userid
        )

    ORDER BY a."AuthorId" DESC;

END;
$function$;



CREATE OR REPLACE FUNCTION public.delete_library_author(
    p_authorid bigint
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    DELETE FROM public."tbl_LibraryAuthor"
    WHERE "AuthorId" = p_authorid;

END;
$function$;


CREATE OR REPLACE FUNCTION public.insert_library_publisher(
    "PublisherId" bigint,
    "PublisherName" character varying,
    "Address" character varying,
    "Phone" character varying,
    email character varying,
    "Narration" character varying,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    INSERT INTO public."tbl_LibraryPublisher"
    (
        "PublisherId",
        "PublisherName",
        "Address",
        "Phone",
        email,
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "PublisherId",
        "PublisherName",
        "Address",
        "Phone",
        email,
        "Narration",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

END;
$function$;


CREATE OR REPLACE FUNCTION public.update_library_publisher(
    "PublisherId" bigint,
    "PublisherName" character varying,
    "Address" character varying,
    "Phone" character varying,
    email character varying,
    "Narration" character varying,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    UPDATE public."tbl_LibraryPublisher" p
    SET
        "PublisherName" = update_library_publisher."PublisherName",
        "Address"       = update_library_publisher."Address",
        "Phone"         = update_library_publisher."Phone",
        email           = update_library_publisher.email,
        "Narration"     = update_library_publisher."Narration",
        "branchId"      = update_library_publisher."branchId",
        "ModifiedDate"  = update_library_publisher."ModifiedDate",
        "ModifiedUser"  = update_library_publisher."ModifiedUser"
    WHERE p."PublisherId" = update_library_publisher."PublisherId";

END;
$function$;




CREATE OR REPLACE FUNCTION public.get_library_publisher_by_id(
    p_publisherid bigint
)
RETURNS TABLE
(
    "PublisherId" bigint,
    "PublisherName" character varying,
    "Address" character varying,
    "Phone" character varying,
    email character varying,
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
        p."PublisherId",
        p."PublisherName",
        p."Address",
        p."Phone",
        p.email,
        p."Narration",
        p."branchId",
        p."CreatedDate",
        p."CreatedUser",
        p."ModifiedDate",
        p."ModifiedUser"
    FROM public."tbl_LibraryPublisher" p
    WHERE p."PublisherId" = p_publisherid;

END;
$function$;



CREATE OR REPLACE FUNCTION public.get_all_library_publisher(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE
(
    "PublisherId" bigint,
    "PublisherName" character varying,
    "Address" character varying,
    "Phone" character varying,
    email character varying,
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
        p."PublisherId",
        p."PublisherName",
        p."Address",
        p."Phone",
        p.email,
        p."Narration",
        p."branchId",
        p."CreatedDate",
        p."CreatedUser",
        p."ModifiedDate",
        p."ModifiedUser"

    FROM public."tbl_LibraryPublisher" p

    WHERE
        (
            p_branchid IS NULL
            OR p."branchId" = p_branchid
        )
        AND
        (
            p_userid IS NULL
            OR p."CreatedUser" = p_userid
        )

    ORDER BY p."PublisherId" DESC;

END;
$function$;



CREATE OR REPLACE FUNCTION public.delete_library_publisher(
    p_publisherid bigint
)
RETURNS void
LANGUAGE plpgsql
AS $function$
BEGIN

    DELETE FROM public."tbl_LibraryPublisher"
    WHERE "PublisherId" = p_publisherid;

END;
$function$;



DROP FUNCTION IF EXISTS public.insert_library_book_issue_students CASCADE;

CREATE OR REPLACE FUNCTION public.insert_library_book_issue_students(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "AccYear" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
	"CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN
    INSERT INTO public."tbl_LibraryBookIssueStudents"
    (
        "BookIssueId",
        "IssueNo",
        "AccYear",
        "IssueDate",
        "ReturnDate",
        "BookDetailsId",
        "Admno",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "BookIssueId",
        "IssueNo",
        "AccYear",
        "IssueDate",
        "ReturnDate",
        "BookDetailsId",
        "Admno",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

    RETURN "BookIssueId";
END;
$$;

DROP FUNCTION IF EXISTS public.update_library_book_issue_students CASCADE;

CREATE OR REPLACE FUNCTION public.update_library_book_issue_students(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "AccYear" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    UPDATE public."tbl_LibraryBookIssueStudents"
    SET
        "IssueNo" = update_library_book_issue_students."IssueNo",
        "AccYear" = update_library_book_issue_students."AccYear",
        "IssueDate" = update_library_book_issue_students."IssueDate",
        "ReturnDate" = update_library_book_issue_students."ReturnDate",
        "BookDetailsId" = update_library_book_issue_students."BookDetailsId",
        "Admno" = update_library_book_issue_students."Admno",
        "Status" = update_library_book_issue_students."Status",
        "branchId" = update_library_book_issue_students."branchId",
        "ModifiedDate" = update_library_book_issue_students."ModifiedDate",
        "ModifiedUser" = update_library_book_issue_students."ModifiedUser"
    WHERE public."tbl_LibraryBookIssueStudents"."BookIssueId"
        = update_library_book_issue_students."BookIssueId";

    RETURN update_library_book_issue_students."BookIssueId";

END;
$$;



DROP FUNCTION IF EXISTS public.get_library_book_issue_students_by_id CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_issue_students_by_id(
    p_bookissueid bigint
)
RETURNS TABLE
(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "AccYear" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookIssueId",
        A."IssueNo",
        A."AccYear",
        A."IssueDate",
        A."ReturnDate",
        A."BookDetailsId",
        A."Admno",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookIssueStudents" A
    WHERE A."BookIssueId" = p_bookissueid;

END;
$$;


DROP FUNCTION IF EXISTS public.get_library_book_issue_students CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_issue_students(
    p_branchid integer DEFAULT NULL,
    p_createduser character varying DEFAULT NULL
)
RETURNS TABLE
(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "AccYear" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookIssueId",
        A."IssueNo",
        A."AccYear",
        A."IssueDate",
        A."ReturnDate",
        A."BookDetailsId",
        A."Admno",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookIssueStudents" A
    WHERE
        (p_branchid IS NULL OR A."branchId" = p_branchid)
        AND
        (p_createduser IS NULL OR A."CreatedUser" = p_createduser)
    ORDER BY A."BookIssueId" DESC;

END;
$$;



DROP FUNCTION IF EXISTS public.delete_library_book_issue_students CASCADE;

CREATE OR REPLACE FUNCTION public.delete_library_book_issue_students(
    p_bookissueid bigint
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    DELETE FROM public."tbl_LibraryBookIssueStudents"
    WHERE "BookIssueId" = p_bookissueid;

    RETURN p_bookissueid;

END;
$$;


DROP FUNCTION IF EXISTS public.insert_library_book_return_students CASCADE;

CREATE OR REPLACE FUNCTION public.insert_library_book_return_students(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    INSERT INTO public."tbl_LibraryBookReturnStudents"
    (
        "BookReturnId",
        "BookReturnNo",
        "BookIssueId",
        "ReturnDate",
        "BookDetailsId",
        "Admno",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "BookReturnId",
        "BookReturnNo",
        "BookIssueId",
        "ReturnDate",
        "BookDetailsId",
        "Admno",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

    RETURN "BookReturnId";

END;
$$;


DROP FUNCTION IF EXISTS public.update_library_book_return_students CASCADE;

CREATE OR REPLACE FUNCTION public.update_library_book_return_students(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    UPDATE public."tbl_LibraryBookReturnStudents"
    SET
        "BookReturnNo" = update_library_book_return_students."BookReturnNo",
        "BookIssueId" = update_library_book_return_students."BookIssueId",
        "ReturnDate" = update_library_book_return_students."ReturnDate",
        "BookDetailsId" = update_library_book_return_students."BookDetailsId",
        "Admno" = update_library_book_return_students."Admno",
        "Status" = update_library_book_return_students."Status",
        "branchId" = update_library_book_return_students."branchId",
        "ModifiedDate" = update_library_book_return_students."ModifiedDate",
        "ModifiedUser" = update_library_book_return_students."ModifiedUser"
    WHERE public."tbl_LibraryBookReturnStudents"."BookReturnId"
        = update_library_book_return_students."BookReturnId";

    RETURN update_library_book_return_students."BookReturnId";

END;
$$;


DROP FUNCTION IF EXISTS public.get_library_book_return_students_by_id CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_return_students_by_id(
    p_bookreturnid bigint
)
RETURNS TABLE
(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookReturnId",
        A."BookReturnNo",
        A."BookIssueId",
        A."ReturnDate",
        A."BookDetailsId",
        A."Admno",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookReturnStudents" A
    WHERE A."BookReturnId" = p_bookreturnid;

END;
$$;


DROP FUNCTION IF EXISTS public.get_library_book_return_students CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_return_students(
    p_branchid integer DEFAULT NULL,
    p_createduser character varying DEFAULT NULL
)
RETURNS TABLE
(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "Admno" character varying,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookReturnId",
        A."BookReturnNo",
        A."BookIssueId",
        A."ReturnDate",
        A."BookDetailsId",
        A."Admno",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookReturnStudents" A
    WHERE
        (p_branchid IS NULL OR A."branchId" = p_branchid)
        AND
        (p_createduser IS NULL OR A."CreatedUser" = p_createduser)
    ORDER BY A."BookReturnId" DESC;

END;
$$;



DROP FUNCTION IF EXISTS public.delete_library_book_return_students CASCADE;

CREATE OR REPLACE FUNCTION public.delete_library_book_return_students(
    p_bookreturnid bigint
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    DELETE FROM public."tbl_LibraryBookReturnStudents"
    WHERE "BookReturnId" = p_bookreturnid;

    RETURN p_bookreturnid;

END;
$$;



DROP FUNCTION IF EXISTS public.insert_library_book_issue_staff CASCADE;

CREATE OR REPLACE FUNCTION public.insert_library_book_issue_staff(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    INSERT INTO public."tbl_LibraryBookIssueStaff"
    (
        "BookIssueId",
        "IssueNo",
        "IssueDate",
        "ReturnDate",
        "BookDetailsId",
        "EmployeeId",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "BookIssueId",
        "IssueNo",
        "IssueDate",
        "ReturnDate",
        "BookDetailsId",
        "EmployeeId",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

    RETURN "BookIssueId";

END;
$$;




DROP FUNCTION IF EXISTS public.update_library_book_issue_staff CASCADE;

CREATE OR REPLACE FUNCTION public.update_library_book_issue_staff(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    UPDATE public."tbl_LibraryBookIssueStaff"
    SET
        "IssueNo" = update_library_book_issue_staff."IssueNo",
        "IssueDate" = update_library_book_issue_staff."IssueDate",
        "ReturnDate" = update_library_book_issue_staff."ReturnDate",
        "BookDetailsId" = update_library_book_issue_staff."BookDetailsId",
        "EmployeeId" = update_library_book_issue_staff."EmployeeId",
        "Status" = update_library_book_issue_staff."Status",
        "branchId" = update_library_book_issue_staff."branchId",
        "ModifiedDate" = update_library_book_issue_staff."ModifiedDate",
        "ModifiedUser" = update_library_book_issue_staff."ModifiedUser"
    WHERE public."tbl_LibraryBookIssueStaff"."BookIssueId"
        = update_library_book_issue_staff."BookIssueId";

    RETURN update_library_book_issue_staff."BookIssueId";

END;
$$;




DROP FUNCTION IF EXISTS public.get_library_book_issue_staff_by_id CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_issue_staff_by_id(
    p_bookissueid bigint
)
RETURNS TABLE
(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookIssueId",
        A."IssueNo",
        A."IssueDate",
        A."ReturnDate",
        A."BookDetailsId",
        A."EmployeeId",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookIssueStaff" A
    WHERE A."BookIssueId" = p_bookissueid;

END;
$$;


DROP FUNCTION IF EXISTS public.get_library_book_issue_staff CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_issue_staff(
    p_branchid integer DEFAULT NULL,
    p_createduser character varying DEFAULT NULL
)
RETURNS TABLE
(
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookIssueId",
        A."IssueNo",
        A."IssueDate",
        A."ReturnDate",
        A."BookDetailsId",
        A."EmployeeId",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookIssueStaff" A
    WHERE
        (p_branchid IS NULL OR A."branchId" = p_branchid)
        AND
        (p_createduser IS NULL OR A."CreatedUser" = p_createduser)
    ORDER BY A."BookIssueId" DESC;

END;
$$;


DROP FUNCTION IF EXISTS public.delete_library_book_issue_staff CASCADE;

CREATE OR REPLACE FUNCTION public.delete_library_book_issue_staff(
    p_bookissueid bigint
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    DELETE FROM public."tbl_LibraryBookIssueStaff"
    WHERE "BookIssueId" = p_bookissueid;

    RETURN p_bookissueid;

END;
$$;


DROP FUNCTION IF EXISTS public.insert_library_book_return_staff CASCADE;

CREATE OR REPLACE FUNCTION public.insert_library_book_return_staff(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    INSERT INTO public."tbl_LibraryBookReturnStaff"
    (
        "BookReturnId",
        "BookReturnNo",
        "BookIssueId",
        "ReturnDate",
        "BookDetailsId",
        "EmployeeId",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "BookReturnId",
        "BookReturnNo",
        "BookIssueId",
        "ReturnDate",
        "BookDetailsId",
        "EmployeeId",
        "Status",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

    RETURN "BookReturnId";

END;
$$;


DROP FUNCTION IF EXISTS public.update_library_book_return_staff CASCADE;

CREATE OR REPLACE FUNCTION public.update_library_book_return_staff(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    UPDATE public."tbl_LibraryBookReturnStaff"
    SET
        "BookReturnNo" = update_library_book_return_staff."BookReturnNo",
        "BookIssueId" = update_library_book_return_staff."BookIssueId",
        "ReturnDate" = update_library_book_return_staff."ReturnDate",
        "BookDetailsId" = update_library_book_return_staff."BookDetailsId",
        "EmployeeId" = update_library_book_return_staff."EmployeeId",
        "Status" = update_library_book_return_staff."Status",
        "branchId" = update_library_book_return_staff."branchId",
        "ModifiedDate" = update_library_book_return_staff."ModifiedDate",
        "ModifiedUser" = update_library_book_return_staff."ModifiedUser"
    WHERE public."tbl_LibraryBookReturnStaff"."BookReturnId"
        = update_library_book_return_staff."BookReturnId";

    RETURN update_library_book_return_staff."BookReturnId";

END;
$$;



DROP FUNCTION IF EXISTS public.get_library_book_return_staff_by_id CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_return_staff_by_id(
    p_bookreturnid bigint
)
RETURNS TABLE
(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookReturnId",
        A."BookReturnNo",
        A."BookIssueId",
        A."ReturnDate",
        A."BookDetailsId",
        A."EmployeeId",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookReturnStaff" A
    WHERE A."BookReturnId" = p_bookreturnid;

END;
$$;


DROP FUNCTION IF EXISTS public.get_library_book_return_staff CASCADE;

CREATE OR REPLACE FUNCTION public.get_library_book_return_staff(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE
(
    "BookReturnId" bigint,
    "BookReturnNo" character varying,
    "BookIssueId" integer,
    "ReturnDate" date,
    "BookDetailsId" integer,
    "EmployeeId" integer,
    "Status" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying,
    "ModifiedDate" timestamp without time zone,
    "ModifiedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        A."BookReturnId",
        A."BookReturnNo",
        A."BookIssueId",
        A."ReturnDate",
        A."BookDetailsId",
        A."EmployeeId",
        A."Status",
        A."branchId",
        A."CreatedDate",
        A."CreatedUser",
        A."ModifiedDate",
        A."ModifiedUser"
    FROM public."tbl_LibraryBookReturnStaff" A
    WHERE
        (p_branchid IS NULL OR A."branchId" = p_branchid)
        AND
        (p_userid IS NULL OR A."CreatedUser" = p_userid)
    ORDER BY A."BookReturnId" DESC;

END;
$$;


DROP FUNCTION IF EXISTS public.delete_library_book_return_staff CASCADE;

CREATE OR REPLACE FUNCTION public.delete_library_book_return_staff(
    p_bookreturnid bigint
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    DELETE FROM public."tbl_LibraryBookReturnStaff"
    WHERE "BookReturnId" = p_bookreturnid;

    RETURN p_bookreturnid;

END;
$$;



DROP FUNCTION IF EXISTS public.get_all_library_books CASCADE;

CREATE OR REPLACE FUNCTION public.get_all_library_books(
    p_branchid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE
(
    "BookId" bigint,
    "BookCode" character varying,
    "BookTitle" character varying,
    "AuthorId" numeric,
    "AuthorName" character varying,
    "JointAuthors" character varying,
    "LanguageId" numeric,
    "Language" character varying,
    "CategoryId" integer,
    "CategoryName" character varying,
    "PurchaseRate" numeric,
    "ISBN" character varying,
    "Volume" character varying,
    "Edition" character varying,
    "ClassNo" character varying,
    "PublisherId" integer,
    "PublisherName" character varying,
    "CD" character varying,
    "PublishingYear" character varying,
    "Reference" character varying,
    "NoofCopies" integer,
    "RackPositiion" character varying,
    "Remarks" character varying,
    "ActiveStatus" boolean,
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
        lb."BookId",
        lb."BookCode",
        lb."BookTitle",
        lb."AuthorId",
        a."AuthorName",
        lb."JointAuthors",
        lb."LanguageId",
        l."Language",
        lb."CategoryId",
        c."CategoryName",
        lb."PurchaseRate",
        lb."ISBN",
        lb."Volume",
        lb."Edition",
        lb."ClassNo",
        lb."PublisherId",
        p."PublisherName",
        lb."CD",
        lb."PublishingYear",
        lb."Reference",
        lb."NoofCopies",
        lb."RackPositiion",
        lb."Remarks",
        lb."ActiveStatus",
        lb."branchId",
        lb."CreatedDate",
        lb."CreatedUser",
        lb."ModifiedDate",
        lb."ModifiedUser"

    FROM public."tbl_LibraryBooks" lb

    LEFT JOIN public."tbl_LibraryAuthor" a
        ON a."AuthorId" = lb."AuthorId"

    LEFT JOIN public."tbl_Language" l
        ON l."LanguageId" = lb."LanguageId"

    LEFT JOIN public."tbl_LibraryCategory" c
        ON c."CategoryId" = lb."CategoryId"

    LEFT JOIN public."tbl_LibraryPublisher" p
        ON p."PublisherId" = lb."PublisherId"

    WHERE
        (
            p_branchid IS NULL
            OR lb."branchId" = p_branchid
        )
        AND
        (
            p_userid IS NULL
            OR lb."CreatedUser" = p_userid
        )

    ORDER BY lb."BookId" DESC;

END;
$function$;



DROP FUNCTION IF EXISTS public.insert_library_books CASCADE;

CREATE OR REPLACE FUNCTION public.insert_library_books(
    "BookId" bigint,
    "BookCode" character varying,
    "BookTitle" character varying,
    "AuthorId" numeric,
    "JointAuthors" character varying,
    "LanguageId" numeric,
    "CategoryId" integer,
    "PurchaseRate" numeric,
    "ISBN" character varying,
    "Volume" character varying,
    "Edition" character varying,
    "ClassNo" character varying,
    "PublisherId" integer,
    "CD" character varying,
    "PublishingYear" character varying,
    "Reference" character varying,
    "NoofCopies" integer,
    "RackPositiion" character varying,
    "Remarks" character varying,
    "ActiveStatus" boolean,
    "branchId" integer,
    "CreatedDate" timestamp without time zone,
    "CreatedUser" character varying
)
RETURNS bigint
LANGUAGE plpgsql
AS $$
BEGIN

    INSERT INTO public."tbl_LibraryBooks"
    (
        "BookId",
        "BookCode",
        "BookTitle",
        "AuthorId",
        "JointAuthors",
        "LanguageId",
        "CategoryId",
        "PurchaseRate",
        "ISBN",
        "Volume",
        "Edition",
        "ClassNo",
        "PublisherId",
        "CD",
        "PublishingYear",
        "Reference",
        "NoofCopies",
        "RackPositiion",
        "Remarks",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    )
    VALUES
    (
        "BookId",
        "BookCode",
        "BookTitle",
        "AuthorId",
        "JointAuthors",
        "LanguageId",
        "CategoryId",
        "PurchaseRate",
        "ISBN",
        "Volume",
        "Edition",
        "ClassNo",
        "PublisherId",
        "CD",
        "PublishingYear",
        "Reference",
        "NoofCopies",
        "RackPositiion",
        "Remarks",
        "ActiveStatus",
        "branchId",
        "CreatedDate",
        "CreatedUser"
    );

    RETURN "BookId";

END;
$$;



DROP FUNCTION IF EXISTS public.check_library_book_available CASCADE;

CREATE OR REPLACE FUNCTION public.check_library_book_available(
    p_bookno character varying DEFAULT NULL,
    p_bookid integer DEFAULT NULL
)
RETURNS TABLE
(
    "BookDetailsId" bigint,
    "BookNo" character varying,
    "BookId" integer,
    "IssuedStatus" boolean,
    "ActiveStatus" boolean
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        bd."BookDetailsId",
        bd."BookNo",
        bd."BookId",
        bd."IssuedStatus",
        bd."ActiveStatus"
    FROM public."tbl_LibraryBooksDetails" bd
    WHERE
        bd."BookNo" = p_bookno
        AND bd."BookId" = p_bookid
        AND bd."IssuedStatus" = false
        AND bd."ActiveStatus" = true;

END;
$$;


DROP FUNCTION IF EXISTS public.get_issued_library_books_details CASCADE;

CREATE OR REPLACE FUNCTION public.get_issued_library_books_details(
    p_bookno character varying DEFAULT NULL,
    p_bookid integer DEFAULT NULL,
    p_booktitle character varying DEFAULT NULL,
    p_authorid integer DEFAULT NULL,
    p_categoryid integer DEFAULT NULL,
    p_userid character varying DEFAULT NULL
)
RETURNS TABLE
(
    "BookDetailsId" bigint,
    "BookNo" character varying,

    "BookId" integer,
    "BookTitle" character varying,

    "AuthorId" integer,
    "AuthorName" character varying,

    "CategoryId" integer,
    "CategoryName" character varying,

    "IssuedStatus" boolean,
    "ActiveStatus" boolean,

    "CreatedUser" character varying
)
LANGUAGE plpgsql
AS $$
BEGIN

    RETURN QUERY

    SELECT
        bd."BookDetailsId",
        bd."BookNo",

        bd."BookId",
        b."BookTitle",

        b."AuthorId",
        a."AuthorName",

        b."CategoryId",
        c."CategoryName",

        bd."IssuedStatus",
        bd."ActiveStatus",

        bd."CreatedUser"

    FROM public."tbl_LibraryBooksDetails" bd

    INNER JOIN public."tbl_LibraryBooks" b
        ON b."BookId" = bd."BookId"

    LEFT JOIN public."tbl_LibraryAuthor" a
        ON a."AuthorId" = b."AuthorId"

    LEFT JOIN public."tbl_LibraryCategory" c
        ON c."CategoryId" = b."CategoryId"

    WHERE
        bd."IssuedStatus" = true

        AND
        (
            p_bookno IS NULL
            OR bd."BookNo" ILIKE '%' || p_bookno || '%'
        )

        AND
        (
            p_bookid IS NULL
            OR bd."BookId" = p_bookid
        )

        AND
        (
            p_booktitle IS NULL
            OR b."BookTitle" ILIKE '%' || p_booktitle || '%'
        )

        AND
        (
            p_authorid IS NULL
            OR b."AuthorId" = p_authorid
        )

        AND
        (
            p_categoryid IS NULL
            OR b."CategoryId" = p_categoryid
        )

        AND
        (
            p_userid IS NULL
            OR bd."CreatedUser" = p_userid
        )

    ORDER BY bd."BookDetailsId" DESC;

END;
$$;




DROP FUNCTION IF EXISTS public.get_overdue_books_report;

CREATE OR REPLACE FUNCTION public.get_overdue_books_report(
    p_employeecode character varying DEFAULT NULL,
    p_admno character varying DEFAULT NULL
)
RETURNS TABLE(
    "IssueType" character varying,
    "BookIssueId" bigint,
    "IssueNo" character varying,
    "IssueDate" date,
    "ReturnDate" date,
    "OverDueDays" integer,
    "BookNo" character varying,
    "BookTitle" character varying,
    "Admno" character varying,
    "Name" character varying,
    "EmployeeId" bigint,
    "EmployeeName" character varying,
    "EmployeeCode" character varying
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        'Student'::character varying AS "IssueType",
        i."BookIssueId",
        i."IssueNo",
        i."IssueDate",
        i."ReturnDate",
        (CURRENT_DATE - i."ReturnDate")::integer AS "OverDueDays",

        bd."BookNo",
        b."BookTitle",

        i."Admno",
        s."Name",

        NULL::bigint AS "EmployeeId",
        NULL::character varying AS "EmployeeName",
        NULL::character varying AS "EmployeeCode"

    FROM public."tbl_LibraryBookIssueStudents" i

    LEFT JOIN public."tbl_StudentAdmission" s
        ON s."Admno" = i."Admno"

    LEFT JOIN public."tbl_LibraryBooksDetails" bd
        ON bd."BookDetailsId" = i."BookDetailsId"

    LEFT JOIN public."tbl_LibraryBooks" b
        ON b."BookId" = bd."BookId"

    LEFT JOIN public."tbl_LibraryBookReturnStudents" r
        ON r."BookIssueId" = i."BookIssueId"

    WHERE r."BookIssueId" IS NULL
      AND i."ReturnDate" < CURRENT_DATE
      AND i."Status" = true

      AND (
            p_admno IS NULL
            OR i."Admno" = p_admno
          )

    UNION ALL

    SELECT
        'Staff'::character varying AS "IssueType",
        i."BookIssueId",
        i."IssueNo",
        i."IssueDate",
        i."ReturnDate",
        (CURRENT_DATE - i."ReturnDate")::integer AS "OverDueDays",

        bd."BookNo",
        b."BookTitle",

        NULL::character varying AS "Admno",
        NULL::character varying AS "Name",

        i."EmployeeId"::bigint,
        e."employeeName" AS "EmployeeName",
        e."employeeCode"

    FROM public."tbl_LibraryBookIssueStaff" i

    LEFT JOIN public."tbl_Employee" e
        ON e."employeeId" = i."EmployeeId"

    LEFT JOIN public."tbl_LibraryBooksDetails" bd
        ON bd."BookDetailsId" = i."BookDetailsId"

    LEFT JOIN public."tbl_LibraryBooks" b
        ON b."BookId" = bd."BookId"

    LEFT JOIN public."tbl_LibraryBookReturnStaff" r
        ON r."BookIssueId" = i."BookIssueId"

    WHERE r."BookIssueId" IS NULL
      AND i."ReturnDate" < CURRENT_DATE
      AND i."Status" = true

      AND (
            p_employeecode IS NULL
            OR e."employeeCode" = p_employeecode
          )

    ORDER BY "ReturnDate", "Name", "EmployeeName";

END;
$function$;

DROP FUNCTION IF EXISTS public.get_student_library_history;

CREATE OR REPLACE FUNCTION public.get_student_library_history(
    p_admno character varying DEFAULT NULL,
    p_fromdate date DEFAULT NULL,
    p_todate date DEFAULT NULL
)
RETURNS TABLE(
    "Admno" character varying,
    "Name" character varying,
    "BookDetailsId" integer,
    "BookCode" character varying,
    "BookTitle" character varying,
    "IssueDate" date,
    "ReturnDate" date
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        i."Admno",
        s."Name",

        i."BookDetailsId",

        b."BookCode",
        b."BookTitle",

        i."IssueDate",
        r."ReturnDate"

    FROM public."tbl_LibraryBookIssueStudents" i

    LEFT JOIN public."tbl_StudentAdmission" s
        ON s."Admno" = i."Admno"

    LEFT JOIN public."tbl_LibraryBookReturnStudents" r
        ON r."BookIssueId" = i."BookIssueId"

    LEFT JOIN public."tbl_LibraryBooksDetails" bd
        ON bd."BookDetailsId" = i."BookDetailsId"

    LEFT JOIN public."tbl_LibraryBooks" b
        ON b."BookId" = bd."BookId"

    WHERE
        (
            p_admno IS NULL
            OR i."Admno" = p_admno
        )

        AND (
            (p_fromdate IS NULL AND p_todate IS NULL)

            OR

            i."IssueDate" BETWEEN
                COALESCE(p_fromdate, i."IssueDate")
                AND
                COALESCE(p_todate, i."IssueDate")
        )

    ORDER BY i."IssueDate" DESC;

END;
$function$;




DROP FUNCTION IF EXISTS public.get_staff_library_history;

CREATE OR REPLACE FUNCTION public.get_staff_library_history(
    p_employeeid integer DEFAULT NULL,
    p_fromdate date DEFAULT NULL,
    p_todate date DEFAULT NULL
)
RETURNS TABLE(
    "EmployeeId" integer,
    "employeeName" character varying,
    "BookDetailsId" integer,
    "BookCode" character varying,
    "BookTitle" character varying,
    "IssueDate" date,
    "ReturnDate" date
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        i."EmployeeId",

        e."employeeName",

        i."BookDetailsId",

        b."BookCode",
        b."BookTitle",

        i."IssueDate",

        r."ReturnDate"

    FROM public."tbl_LibraryBookIssueStaff" i

    LEFT JOIN public."tbl_Employee" e
        ON e."employeeId" = i."EmployeeId"

    LEFT JOIN public."tbl_LibraryBookReturnStaff" r
        ON r."BookIssueId" = i."BookIssueId"

    LEFT JOIN public."tbl_LibraryBooksDetails" bd
        ON bd."BookDetailsId" = i."BookDetailsId"

    LEFT JOIN public."tbl_LibraryBooks" b
        ON b."BookId" = bd."BookId"

    WHERE
        (
            p_employeeid IS NULL
            OR i."EmployeeId" = p_employeeid
        )

        AND (
            (p_fromdate IS NULL AND p_todate IS NULL)

            OR

            i."IssueDate" BETWEEN
                COALESCE(p_fromdate, i."IssueDate")
                AND
                COALESCE(p_todate, i."IssueDate")
        )

    ORDER BY i."IssueDate" DESC;

END;
$function$;


DROP FUNCTION IF EXISTS public.get_available_books_report;

CREATE OR REPLACE FUNCTION public.get_available_books_report(
    p_bookno character varying DEFAULT NULL,
    p_booktitle character varying DEFAULT NULL,
    p_authorid integer DEFAULT NULL
)
RETURNS TABLE(
    "BookDetailsId" bigint,
    "BookNo" character varying,
    "BookId" bigint,
    "BookCode" character varying,
    "BookTitle" character varying,
    "AuthorId" integer,
    "AuthorName" character varying,
    "IssuedStatus" boolean,
    "ActiveStatus" boolean
)
LANGUAGE plpgsql
AS $function$
BEGIN

    RETURN QUERY

    SELECT
        bd."BookDetailsId",
        bd."BookNo",

        b."BookId",
        b."BookCode",
        b."BookTitle",

        b."AuthorId",

        a."AuthorName",

        bd."IssuedStatus",
        bd."ActiveStatus"

    FROM public."tbl_LibraryBooksDetails" bd

    LEFT JOIN public."tbl_LibraryBooks" b
        ON b."BookId" = bd."BookId"

    LEFT JOIN public."tbl_LibraryAuthor" a
        ON a."AuthorId" = b."AuthorId"

    WHERE
        bd."IssuedStatus" = false

        AND (
            p_bookno IS NULL
            OR bd."BookNo" ILIKE '%' || p_bookno || '%'
        )

        AND (
            p_booktitle IS NULL
            OR b."BookTitle" ILIKE '%' || p_booktitle || '%'
        )

        AND (
            p_authorid IS NULL
            OR b."AuthorId" = p_authorid
        )

    ORDER BY
        b."BookTitle",
        bd."BookNo";

END;
$function$;



commit;