<?php
return [
    'adminEmail'                        => 'admin@example.com',
    'supportEmail'                      => 'support@example.com',
    'user.passwordResetTokenExpire'     => 3600,
    
    'og_title'                  => ['property' => 'og:title', 'content' => 'title'],
    'og_description'            => ['property' => 'og:description', 'content' => 'description'],
    'og_type'                   => ['property' => 'og:type', 'content' => 'website'],
    'og_url'                    => ['property' => 'og:url', 'content' => '/'],
    'og_image'                  => ['property' => 'og:image', 'content' => 'image'],    
    
    'twitter_title'             => ['property' => 'twitter:title', 'content' => 'title'],
    'twitter_description'       => ['property' => 'twitter:description', 'content' => 'description'],
    'twitter_card'              => ['property' => 'twitter:card', 'content' => 'website'],
    'twitter_url'               => ['property' => 'twitter:url', 'content' => '/'],
    'twitter_image'             => ['property' => 'twitter:image', 'content' => 'image'],      
    
    'googleplus_name'           => ['itemprop' => 'name', 'content' => 'title'],
    'googleplus_description'    => ['itemprop' => 'description', 'content' => 'description'],
    'googleplus_image'          => ['itemprop' => 'image', 'content' => 'image'], 
    
    'onBeginRequest'            => create_function('$event', 'return ob_start("ob_gzhandler");'),
    'onEndRequest'              => create_function('$event', 'return ob_end_flush();'),    
    
    'GOOGLE_API_KEY'            => 'AIzaSyAkkJTa7erb_WQNe78_cvVBo8-nsvKlu9c', // use your own api key
    'googleMapsApiKey'          => 'AIzaSyAkkJTa7erb_WQNe78_cvVBo8-nsvKlu9c', // use your own api key
    
   
/*
 * GLOBAL
 */     
    
    'Copyright'             => 'Copyright By Nanta Es',
    'App Version'           => '3.0.0',
    'Website'               => 'http://www.escyber.com/',
    
    'Theme_Global'          => 'Global',
    'Theme_Active'          => 'home8',   
    
    'Cache_Model'               => 'mdl',
    'Cache_Token'               => 'tkn',
    'Cache_Lookup'              => 'lkp',
    'Cache_Lookup_Label'        => 'lkl',        


/*
 * ENROLMENT FEATURE
 */    

    'Enrolment-Enabled'         => true,
    'Feat-Applicant'            => true,
    'Feat-Applicant-Academic'   => false,
    'Feat-Applicant-Almamater'  => true,
    'Feat-Applicant-Family'     => true,
    'Feat-Applicant-Grade'      => true,
    'Feat-Applicant-Document'   => false,
    'Feat-Applicant-Print'      => true,
    'Register_Date_Due'         => '2021-02-21 23:59:59',
    'Register_Date_Start'       => '2021-01-10 08:00:00',
    
/*
 * *****************************************************************************
 */         
    
/*
 * PRODUCT FEATURE
 */      
    
    'Portfolio-Enabled'         => false,    
    
/*
 * *****************************************************************************
 */     
    
    //PACE WIDGET
    'Pace-Theme'            => 'loading-bar',
    'Pace-Color'            => 'black',    
    
    //BLOG & COMMENT
    'GuestCanComment'       => false,
    'UserCanComment'        => false,

    'Data_Query_Limit'      => 100,
    'Data_Each_Limit'       => 10,    


    //CONTENT GLOBAL   
    'ContentToken_Logo1'              => '001',
    'ContentToken_Logo2'              => '002',
    
    'ContentToken_Profile'            => '005',
    'ContentToken_Deskripsi'          => '006',
    'ContentToken_Links'              => '007',
    'ContentToken_Term'               => '008',
    'ContentToken_About'              => '009',

    'ContentToken_Description'        => '011',
    'ContentToken_Keyword'            => '012',


////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////    

    'Cache_Lookup'                      => 'lkp',
    'Cache_Token'                       => 'tkn',
    'Cache_Title'                       => 'ttl',
    'Cache_Lookup_Label'                => 'lkl',    
    'Cache_Content'                     => 'ctn',
    'Cache_Education'                   => 'edu',
    'Cache_Occupation'                  => 'occ',
    'Cache_Income'                      => 'inc',
    
/*
 * COUNTER
 */     
    'Counter_Applicant'                => 'SNA',
    
    
/*
 * LOOKUP TYPE
 */     
    
    'LookupCategory_NA'                => 'NA',
    'LookupCategory_YesNo'             => 'YesNo',
    'LookupCategory_PrivatePublic'     => 'PrivatePublic',
    'LookupCategory_DraftPublish'      => 'DraftPublish',
    'LookupCategory_Gender'            => 'Gender',
    'LookupCategory_CommentCategory'   => 'CommentCategory',
    'LookupCategory_BloodType'         => 'BloodType',
    'LookupCategory_ChildStatus'       => 'ChildStatus',
    'LookupCategory_TuitionPayer'      => 'TuitionPayer',
    'LookupCategory_SchoolStatus'      => 'SchoolStatus',
    'LookupCategory_FamilyType'        => 'FamilyType',

////////////////////////////////////////////////////////////////////////////////    
    
/*
 * LOOKUP TOKEN
 */       
    'LookupToken_NA'                  => 'XNA',
    
    'LookupToken_YES'                 => 'YES',
    'LookupToken_NO'                  => 'XNO',
    
    'LookupToken_MLE'                 => 'MLE',
    'LookupToken_FML'                 => 'FML',    
    
    'LookupToken_Draft'               => 'DRF',
    'LookupToken_Publish'             => 'PBH',    
    
    'LookupToken_Private'             => 'PRI',
    'LookupToken_Public'              => 'PBC',        
    
    'LookupToken_Approved'            => 'APR',    
    'LookupToken_Rejected'            => 'REJ',    
    'LookupToken_Pending'             => 'PEN',    
    
    'LookupToken_Blog'                => 'BLG',    
    'LookupToken_Picture'             => 'PCT',    
    
    'LookupToken_FamilyFather'        => 'FFA',   
    'LookupToken_FamilyMother'        => 'FMO',
    'LookupToken_FamilyGuardian'      => 'FGU',
    
    'LookupToken_ChildBiological'     => 'CBL',   
    'LookupToken_ChildStep'           => 'STE',   
    'LookupToken_ChildAdoption'       => 'ADP',   
    
////////////////////////////////////////////////////////////////////////////////    
////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////    
    

////////////////////////////////////////////////////////////////////////////////
    'Attribute_Claim'                   => 'Tagihan',
    'Attribute_Surcharge'               => 'Biaya',
    'Attribute_Penalty'                 => 'Denda',
    'Attribute_Total'                   => 'Total',
    'Attribute_Discount'                => 'Diskon',
    'Attribute_Payment'                 => 'Bayar',
    'Attribute_Balance'                 => 'Balance',        
    
//    'Attribute_CreateTime'              => 'Tgl Simpan',
//    'Attribute_UpdateTime'              => 'Tgl Perbaharui',
//    'Attribute_CreateBy'                => 'Disimpan',
//    'Attribute_UpdateBy'                => 'Diperbaharui',    
    
    'Attribute_CreatedAt'       => 'Tgl Simpan',
    'Attribute_UpdatedAt'       => 'Tgl Perbaharui',
    'Attribute_CreatedBy'       => 'Disimpan',
    'Attribute_UpdatedBy'       => 'Diperbaharui',
    'Attribute_DeletedAt'       => 'Tgl Hapus',
    'Attribute_DeletedBy'       => 'Dihapus',
    
    ////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////
    
    'Attribute_AcademicYear'            => 'Tahun Ajaran',
    'Attribute_Account'                 => 'Account',
    'Attribute_AccountPayable'          => 'Payable',
    'Attribute_AccountReceivable'       => 'Receivable',
    'Attribute_Address'                 => 'Alamat',
    'Attribute_AddressStreet'           => 'Jalan',
    'Attribute_AddressVillage'          => 'Dusun',
    'Attribute_AddressSubDistrict'      => 'Kecamatan',
    'Attribute_AddressCity'             => 'Kab/Kota',
    'Attribute_AddressProvince'         => 'Provinsi',
    'Attribute_Applicant'               => 'Pendaftar',
    'Attribute_Album'                   => 'Album',
    'Attribute_Amount'                  => 'Jumlah',
    'Attribute_Author'                  => 'Penulis',
    'Attribute_Area'                    => 'Area',
    'Attribute_AssemblyType'            => 'Jenis',
    'Attribute_AssemblyCost'            => 'Biaya Pasang',
    'Attribute_ApprovalStatus'          => 'Approval',
    'Attribute_ApprovedBy'              => 'Disetujui Oleh',
    
    'Attribute_BirthCertificateNumber'  => 'No Akte Kelahiran',
    'Attribute_BillingStatus'           => 'Tagihan',
    'Attribute_Billing'                 => 'Penagihan',
    'Attribute_BillingCycle'            => 'Siklus Tagihan',
    'Attribute_Blog'                    => 'Blog',
    'Attribute_BloodType'               => 'Gol Darah',
    'Attribute_BirthPlace'              => 'Tempat Lahir',
    'Attribute_DateBirth'               => 'Tgl Lahir',
    'Attribute_BirthOrder'              => 'Anak Ke',

    'Attribute_Cover'                   => 'Cover',
    'Attribute_Course'                  => 'Pelajaran',
    'Attribute_ChildStatus'             => 'Status Anak',
    'Attribute_Content'                 => 'Konten',
    'Attribute_Category'                => 'Kategori',
    'Attribute_Customer'                => 'Pelanggan',
    'Attribute_CustomerNumber'          => 'Number',
    'Attribute_Citizenship'             => 'Warga Negara',
    'Attribute_CertificateSerialNumber' => 'No Ijazah',
    
    'Attribute_DateAssembly'            => 'Tgl Pasang',
    'Attribute_DateIssued'              => 'Tgl Issued',
    'Attribute_DateDue'                 => 'Tgl Jto',
    'Attribute_DateStart'               => 'Tgl Mulai',
    'Attribute_DateEnd'                 => 'Tgl Selesai',
    'Attribute_DateExpired'             => 'Tgl Expired',
    'Attribute_DateEffective'           => 'Tgl Berlaku',
    'Attribute_DateGraduation'          => 'Tgl Lulus',
    'Attribute_DateFinal'               => 'Tgl Finalisasi',
    'Attribute_DateApproval'            => 'Tgl Approval',
    
    'Attribute_Description'             => 'Deskripsi',
    'Attribute_Document'                => 'Dokumen',
    'Attribute_Dependent'               => 'Jml Tanggungan',
    'Attribute_Disability'              => 'Disabilitas/Difabel',
    'Attribute_Device'                  => 'Device',
    'Attribute_Distance'                => 'Jarak (Km)',
    
    'Attribute_Email'                   => 'Email',
    'Attribute_Employment'              => 'Jabatan',
    'Attribute_EducationalStage'        => 'Tingkat Pendidikan',
    'Attribute_ExaminationSerialNumber' => 'No SKHUN',
    'Attribute_ExaminationCardNumber'   => 'No Peserta UN',
    
    'Attribute_FileName'                => 'File',
    'Attribute_Feature'                 => 'Feature',
    'Attribute_FinalStatus'             => 'Finalisasi',
    
    'Attribute_GenderStatus'            => 'Jenis Kelamin',
    'Attribute_Grade'                   => 'Nilai',
    
    'Attribute_Height'                  => 'Tinggi (cm)',
    'Attribute_Hobby'                   => 'Hobi',
    
    'Attribute_IdentityNumber'          => 'NIK',
    'Attribute_Invoice'                 => 'Invoice',
    'Attribute_Icon'                    => 'Icon',
    'Attribute_Income'                  => 'Penghasilan',
    'Attribute_Illness'                 => 'Riwayat Sakit/Cidera',
    'Attribute_Initial'                 => 'Inisial',
    
    'Attribute_Label'                   => 'Label',
    'Attribute_Location'                => 'Lokasi',
    
    'Attribute_Latitude'                => 'Latitude',
    'Attribute_Longitude'               => 'Longitude',
    
    'Attribute_MonthPeriod'             => 'Periode',
    'Attribute_MonthlyFee'              => 'Iuran',
    'Attribute_Measure'                 => 'Satuan',
    
    'Attribute_Network'                         => 'Lokasi',
    'Attribute_NickName'                        => 'Nama Panggilan',
    'Attribute_NationalRegistrationNumber'      => 'NISN',   
    'Attribute_NationalSchoolPrincipalNumber'   => 'NPSN',  
    'Attribute_NativeLanguage'                  => 'Bahasa Sehari-hari',
 
    'Attribute_Outlet'                  => 'Outlet',
    'Attribute_Overdue'                 => 'Telat',
    'Attribute_OverdueStatus'           => 'Ovd',
    'Attribute_Occupation'              => 'Pekerjaan',
    
    'Attribute_PhoneNumber'             => 'Telpon',
    'Attribute_PublishStatus'           => 'Publish',
    'Attribute_PinnedStatus'            => 'Pinned',
    
    'Attribute_RecordNumber'            => 'Nomor',
    'Attribute_Residence'               => 'Tempat Tinggal',
    
    'Attribute_Title'                   => 'Nama',
    'Attribute_Token'                   => 'Kode',
    'Attribute_Type'                    => 'Jenis',
    'Attribute_Total'                   => 'Total',
    'Attribute_Transportation'          => 'Transportasi',
    'Attribute_TuitionPayer'            => 'Penanggung Biaya',
    
    'Attribute_Url'                     => 'Url',
    
    'Attribute_RowStart'                => 'Baris Awal',
    'Attribute_RowEnd'                  => 'Baris Akhir',

    'Attribute_Product'                 => 'Produk',
    'Attribute_Price'                   => 'Harga',
    
    'Attribute_Quantity'                => 'Jumlah',
    
    'Attribute_Receivable'              => 'Penerimaan',
    'Attribute_Religion'                => 'Agama',
    
    'Attribute_Service'                 => 'Layanan',
    'Attribute_Status'                  => 'Status',
    'Attribute_Staff'                   => 'Staff',
    'Attribute_Sequence'                => 'Sequence',
    'Attribute_SchoolRegistrationNumber' => 'NIS', 
    'Attribute_Sibling'                 => 'Jml Saudara Kandung',
    'Attribute_StepSibling'             => 'Jml Saudara Tiri',
    'Attribute_StudyTimeLength'         => 'Lama Belajar (Th)',  
    'Attribute_Semester'                => 'Semester',
    
    'Attribute_User'                    => 'User',
    
    'Attribute_ViewCounter'             => 'Counter',
    'Attribute_Validity'                => 'Validasi',
    'Attribute_Village'                 => 'Desa',   
    
    'Attribute_Weight'                  => 'Berat (kg)',      
    
];
