<?php

/*
  |--------------------------------------------------------------------------
  | Web Routes
  |--------------------------------------------------------------------------
  |
  | Here is where you can register web routes for your application. These
  | routes are loaded by the RouteServiceProvider within a group which
  | contains the "web" middleware group. Now create something great!
  |
 */

Route::get('/', 'UserController@index')->name('login');
Route::group(['namespace' => 'Admin', 'prefix' => 'admin'], function () {
    Route::get('/jinesh', 'JineshController@show');
});

Route::post('/checklogin', 'UserController@checklogin')->name('checklogin');
Route::get('/register', 'UserController@register')->name('register');
Route::post('/logout', 'UserController@logout')->name('logout');
Route::get('/logout', 'UserController@logout')->name('mainlogout');
Route::get('/successlogin', 'UserController@successlogin')->middleware(['auth', 'short.cache','session.timeout'])->name('successlogin');
Route::get('customer/add', 'Customer\CustomerController@addLeads')->middleware(['auth', 'short.cache','session.timeout'])->name('customeradd');
Route::post('customer/save', 'Customer\CustomerController@savecustomer')->middleware(['auth', 'short.cache','session.timeout'])->name('savecustomer');
Route::get('customer/{customerId}/editdata', 'Customer\CustomerController@editCustomerData')->middleware(['auth', 'short.cache','session.timeout'])->name('editcustomer');
Route::post('customer/{customerId}/updatecustomerdata', 'Customer\CustomerController@updateCustomerData')->middleware(['auth', 'short.cache','session.timeout'])->name('updatecustomerdata');
Route::get('customer/listCustomer', 'Customer\CustomerController@listCustomerDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('listcustomerdata');
Route::get('customer/getCustomerdata/{type}', 'Customer\CustomerController@getCustomerListingData')->middleware(['auth', 'short.cache','session.timeout'])->name('getcustomerdata');
Route::get('customer/columnsetting', 'Customer\CustomerController@getColumnSettingData')->middleware(['auth', 'short.cache','session.timeout'])->name('getcustomerColumnsettingdata');
Route::get('customer/{customerId}/overview', 'Customer\CustomerController@overviewCustomerData')->middleware(['auth', 'short.cache','session.timeout'])->name('customeroverview');
Route::post('customer/{customerId}/noteadd', 'Customer\CustomerController@noteAdd')->middleware(['auth', 'short.cache','session.timeout'])->name('newnote');
Route::get('customer/customerfilter', 'Customer\CustomerController@customerFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardcustomerfilter');
Route::post('customer/{customerId}/logdata', 'Customer\CustomerController@logData')->middleware(['auth', 'short.cache','session.timeout'])->name('customerlogdata');
Route::post('customer/{customerId}/documentdata', 'Customer\CustomerController@documentData')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdocdata');
Route::get('customer/{customerId}/documentaddform', 'Customer\CustomerController@documentForm')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdocaddform');
Route::post('customer/{customerId}/savedocument', 'Customer\CustomerController@documentDetailSave')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdocdetailsave');
Route::post('customer/{customerId}/deletedocument', 'Customer\CustomerController@documentDelete')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdocdelete');
Route::get('customer/{customerId}/editdocument/{documentId}', 'Customer\CustomerController@documentEdit')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdocedit');

Route::post('customer/{customerId}/documentedit/{documentId}', 'Customer\CustomerController@documentDataEdit')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdocdetailedit');
Route::get('customer/{customerId}/addcontactperson', 'Customer\CustomerController@addContactPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('addcontactperson');
Route::post('customer/{customerId}/savecontactperson', 'Customer\CustomerController@saveContactPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('savecontactperson');
Route::get('customer/{customerId}/editcontactperson/{contactId}', 'Customer\CustomerController@editContactPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('editcontactperson');
Route::post('customer/{customerId}/updatecontactperson/{contactId}', 'Customer\CustomerController@updatecontactPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('updatecontactperson');

Route::get('customer/{customerId}/deletecontactpersonconfirm/{contactId}', 'Customer\CustomerController@deleteContatctPersonConfirm')->middleware(['auth', 'short.cache','session.timeout'])->name('deletecontactpersonconfirm');
Route::post('customer/{customerId}/deletecontactperson/{contactId}', 'Customer\CustomerController@deleteContatctPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('deletecontactperson');

Route::get('customer/{customerId}/addcustomeraddress', 'Customer\CustomerController@addcustomerAddress')->middleware(['auth', 'short.cache','session.timeout'])->name('addcustomeraddress');
Route::post('customer/{customerId}/savecontactaddress', 'Customer\CustomerController@saveContactAddress')->middleware(['auth', 'short.cache','session.timeout'])->name('savecontactaddress');

Route::get('customer/{customerId}/deletecontactaddressconfirm/{addressId}', 'Customer\CustomerController@deleteContatctAddressConfirm')->middleware(['auth', 'short.cache','session.timeout'])->name('deletecontactaddressconfirm');
Route::post('customer/{customerId}/deletecontactaddress/{addressId}', 'Customer\CustomerController@deletecontactAddress')->middleware(['auth', 'short.cache','session.timeout'])->name('deletecontactaddress');

Route::get('customer/{customerId}/editcontactaddress/{addressId}', 'Customer\CustomerController@editContactAddress')->middleware(['auth', 'short.cache','session.timeout'])->name('editcontactaddress');
Route::post('customer/{customerId}/updatecontactaddress/{addressId}', 'Customer\CustomerController@updatecontactAddress')->middleware(['auth', 'short.cache','session.timeout'])->name('updatecontactaddress');

Route::post('customer/{customerId}/quoterequestlist', 'Quote\QuoteController@quoterequestList')->middleware(['auth', 'short.cache','session.timeout'])->name('quoterequestlist');

Route::get('customer/{customerId}/getquoterequestform', 'Quote\QuoteController@getquoterequestForm')->middleware(['auth', 'short.cache','session.timeout'])->name('getquoterequestform');

Route::post('customer/{customerId}/savecrmrequest', 'Quote\QuoteController@savecrmrequestForm')->middleware(['auth', 'short.cache','session.timeout'])->name('savecrmrequest');

Route::get('customer/{customerId}/editquoterequest/{requestId}', 'Quote\QuoteController@getquoterequestEditForm')->middleware(['auth', 'short.cache','session.timeout'])->name('getquoterequesteditform');
Route::post('customer/{customerId}/editcrmrequest/{requestId}', 'Quote\QuoteController@updatecrmRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('editcrmrequest');
Route::get('customer/quoterequestOverview/{requestId}', 'Quote\QuoteController@requestOverView')->middleware(['auth', 'short.cache','session.timeout'])->name('quoterequestOverview');
Route::get('customer/crmrequestOverview/{requestId}', 'Quote\QuoteController@crmOverviewDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('crmrequestOverview');

Route::post('customer/crmrequestlog/{requestId}', 'Quote\QuoteController@crmLogDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('crmrequestlogdata');
Route::post('customer/{customerId}/crmdocument/{crmId}', 'Quote\QuoteController@customerCrmDocumentDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmdocuments');

Route::get('customer/{customerId}/crmdocumentaddform/{crmId}', 'Quote\QuoteController@customerCrmDocumentForm')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmdocaddform');

Route::post('customer/{customerId}/crmdocumentsave/{crmId}', 'Quote\QuoteController@customerCrmDocumentSave')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmdocdetailsave');

Route::post('customer/{customerId}/crmdocumentdelete/{crmId}', 'Quote\QuoteController@customerCrmDocumentDelete')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmdocdetaildelete');
Route::post('customer/{customerId}/crmdocumenteditform/{crmId}', 'Quote\QuoteController@customercrmdocumentEdit')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmdocumenteditform');
Route::post('customer/{customerId}/crmdocumenteditdata/{crmId}', 'Quote\QuoteController@customercrmdocumentDataEdit')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmdocdetailedit');

Route::get(
    'customer/{customerId}/getCustomerDownload/{policyId}/{filename}',
    'Customer\CustomerController@getCustomerDownload'
)->middleware(['auth'])->where('filename', '.*')
 ->name('getCustomerDownload');

Route::get('customer/{customerId}/crmrequestStatusForm/{crmId}/type/{type}/{status}', 'Quote\QuoteController@customerCrmStatusChangeForm')->middleware(['auth', 'short.cache','session.timeout'])->name('getStatusEditform');

Route::post('customer/{customerId}/crmrequeststatusedit/{crmId}', 'Quote\QuoteController@customerCrmStatusUpdate')->middleware(['auth', 'short.cache','session.timeout'])->name('customercrmstatusedit');
Route::get('customer/{customerId}/brokenslip/{crmId}', 'Quote\QuoteController@brokenslipMainForm')->middleware(['auth', 'short.cache','session.timeout'])->name('brokenslipmainform');
Route::post('customer/{customerId}/brokenslipfields/{crmId}', 'Quote\QuoteController@brokenslipSubfields')->middleware(['auth', 'short.cache','session.timeout'])->name('brokenslipfields');

Route::post('customer/{customerId}/generatebrokingslip/{crmId}', 'Quote\QuoteController@generateBrokingSlip')->middleware(['auth', 'short.cache','session.timeout'])->name('generateBrokingSlip');
Route::get('customer/{customerId}/download/{type}/{crmId}/{filename}/{policyId}', 'Customer\CustomerController@getFileDownload')->middleware(['auth', 'short.cache','session.timeout'])->name('getfiledownload');

Route::get('customer/{customerId}/viewfiles/{type}/{crmId}/{filename}', 'Quote\QuoteController@viewFiles')->middleware(['auth', 'short.cache','session.timeout'])->name('viewfile');
Route::get('customer/{customerId}/deletebrokingslip/{crmId}/{filename}/{docId}', 'Quote\QuoteController@deleteBrokingSlip')->middleware(['auth', 'short.cache','session.timeout'])->name('deletebrokingslip');

Route::get('customer/{customerId}/sendbrokenslippopup/{crmId}/{docId}', 'Quote\QuoteController@senBrokingSlipForm')->middleware(['auth', 'short.cache','session.timeout'])->name('sendbrokenslippopup');

Route::get('customer/{customerId}/sendquotespopup/{crmId}/{docId}/{type}', 'Quote\QuoteController@sendQuoteForm')->middleware(['auth', 'short.cache','session.timeout'])->name('sendquotespopup');

Route::post('customer/{customerId}/sendmaildocument/{type}/{crmId}/{docId}', 'Quote\QuoteController@sendMailDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('sendMailDocument');

Route::post('customer/{customerId}/brokingSliplist/{crmId}', 'Quote\QuoteController@brokingSlipDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('brokingsliplist');

Route::post('customer/{customerId}/createquote/{crmId}', 'Quote\QuoteController@createQuotes')->middleware(['auth', 'short.cache','session.timeout'])->name('createquote');
Route::get('customer/{customerId}/quoteuploadform/{crmId}/{brokenId}', 'Quote\QuoteController@quoteUploadForm')->middleware(['auth', 'short.cache','session.timeout'])->name('quoteuploadform');

Route::post('customer/{customerId}/quotelisting', 'Customer\CustomerController@customerquoteDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('quotelisting');

Route::get('customer/{customerId}/comparisondocuploadform/{crmId}', 'Customer\CustomerController@comparisonUploadForm')->middleware(['auth', 'short.cache','session.timeout'])->name('comparisonuploadform');

Route::get('customer/{customerId}/issuancedocsendform/{crmId}/quote/{quoteId}', 'Quote\QuoteController@getIssuanceDocSendForm')->middleware(['auth', 'short.cache','session.timeout'])->name('issuancedocsendform');

Route::post('customer/{customerId}/sendissuancemaildocument/{crmId}/quote/{quoteId}', 'Customer\CustomerController@sendIssuanceMailDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('sendissuancemaildocument');
Route::get('customer/{customerId}/policy/add/{crmId}/quote/{quoteId}', 'Policy\PolicyController@addPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('addpolicy');

Route::post('customer/seachcustomer/{type}', 'Customer\CustomerController@searchCustomer')->name('seachcustomer');

Route::post('customer/savepolicydetails', 'Policy\PolicyController@savePolicyDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('savepolicydetails');

Route::post('customer/productfields', 'Policy\PolicyController@getProductfields')->middleware(['auth', 'short.cache','session.timeout'])->name('productfields');
Route::post('customer/generateinstallment', 'Policy\PolicyController@generateInstallment')->middleware(['auth', 'short.cache','session.timeout'])->name('generateinstallment');

Route::get('policy/createpolicy', 'Policy\PolicyController@createPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('createpolicy');

Route::get('policy/listpolicy', 'Policy\PolicyController@listPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('listpolicy');

Route::get('policy/policyoverview/{policyId}', 'Policy\PolicyController@policyDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('policyoverview');

Route::post('/policy/{customerId}/document/{policyId}', 'Policy\PolicyController@documentDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('policydocuments');
Route::get('/policy/{policyId}/{productId}/objectform/{objectId}', 'Policy\PolicyController@editObjectForm')->middleware(['auth', 'short.cache','session.timeout'])->name('editobjectform');

Route::post('/policy/{policyId}/objectupdate/{objectId}', 'Policy\PolicyController@updateObjectDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updateobjectdata');
Route::get('/policy/{policyId}/product/{productId}', 'Policy\PolicyController@updateCoverageInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('updatecoveragedata');
Route::post('/policy/{policyId}/editproduct', 'Policy\PolicyController@editProductInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('editproductdata');

Route::get('/policy/{policyId}/edit', 'Policy\PolicyController@editPolicyInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('editpolicy');
Route::post('/policy/updateinfo', 'Policy\PolicyController@updatePolicyDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updatepolicyinfo');
Route::post('/policy/deleteObject', 'Policy\PolicyController@removeObject')->middleware(['auth', 'short.cache','session.timeout'])->name('removeobject');

Route::post('/policy/{policyId}/createObject', 'Policy\PolicyController@creatNewobject')->middleware(['auth', 'short.cache','session.timeout'])->name('createnewobject');
Route::post('/policy/{policyId}/regenerateInstallment', 'Policy\PolicyController@regenerateInstallment')->middleware(['auth', 'short.cache','session.timeout'])->name('regenerateinstallment');

Route::get('/policy/{policyId}/premiuminfodata', 'Policy\PolicyController@getPremiumInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('getpremiuminfodata');
Route::post('/policy/{policyId}/updatepremiuminfodata', 'Policy\PolicyController@savePremiumInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('updatepremiuminfodata');
Route::get('/dashboard', 'Dashboard\DashboardController@dashboardInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboard');

Route::get('/listRequest/status/{status}', 'Dashboard\DashboardController@listCustomerRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('customerrequest');

Route::post('policy/{policyId}/logdata', 'Policy\PolicyController@getPolicyLogInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('policylogdata');
Route::get('customer/{customerId}/addcontactconnection', 'Customer\CustomerController@getcustomerconnectionForm')->middleware(['auth', 'short.cache','session.timeout'])->name('addcontactconnection');
Route::post('customer/{customerId}/saveconnection', 'Customer\CustomerController@savecustomerconnectionDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('saveconnectiondetails');

Route::get('customer/{customerId}/editconnectionform/{connectionid}', 'Customer\CustomerController@getcustomerconnectionDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('editconnectiondetailsform');
Route::post('customer/{customerId}/updateconnection/{connectionid}', 'Customer\CustomerController@updateConnectionDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updateconnectiondetails');
Route::post('customer/{customerId}/deleteconnection/{connectionid}', 'Customer\CustomerController@deleteConnection')->middleware(['auth', 'short.cache','session.timeout'])->name('deletecustomerconnection');

Route::get('policy/editinstallment/{id}', 'Policy\PolicyController@editInsatllmentInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('editinstallment');
Route::post('policy/updateinstallment/{id}', 'Policy\PolicyController@updateInstallment')->middleware(['auth', 'short.cache','session.timeout'])->name('updateinstallment');

Route::get('customer/request/{type}/{id}/{flag}', 'Customer\CustomerController@UpdateFlagDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updatecrmrequestnotificationflag');
Route::post('customer/changenotificationflag', 'Customer\CustomerController@changeNotificationFlag')->middleware(['auth', 'short.cache','session.timeout'])->name('changenotificationflag');
Route::post('policy/crmrequest/{policyId}', 'Policy\PolicyController@endorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementrequest');

Route::get('policy/crmrequest/{policyId}/addrequest', 'Policy\PolicyController@createendorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('addendorsementrequest');
Route::post('policy/crmrequest/{policyId}/save', 'Policy\PolicyController@saveCrmRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('saveendorsementcrmrequest');
Route::get('policy/crmrequest/{policyId}/overview/{requestId}', 'Policy\PolicyController@endorsementCrmRequestOverview')->middleware(['auth','session.timeout'])->name('overviewendorsementcrmrequest');
Route::get('policy/crmrequest/{policyId}/edit/{requestId}', 'Policy\PolicyController@editCrmRequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('editcrmrequestdata');
Route::post('policy/crmrequest/{policyId}/update', 'Policy\PolicyController@updateCrmRequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('updateendorsementcrmrequest');
Route::post('policy/crmrequest/{policyId}/updatestatus', 'Policy\PolicyController@updateCrmRequestStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('updateendorsementrequeststatus');
Route::post('policy/crmrequest/{Id}/uploaddocument', 'Policy\PolicyController@uploadCrmDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementcrmdocumentsave');
Route::post('policy/crmrequest/{Id}/editdocument', 'Policy\PolicyController@updateCrmDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementcrmdocumentedit');
Route::get('policy/crmrequest/{Id}/remove', 'Policy\PolicyController@deleteCrmDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementcrmdocumentremove');
//Endorsement related routes
Route::get('policy/endorsement/{crmId}/add', 'Endorsement\EndorsementController@addEndorsement')->middleware(['auth', 'short.cache','session.timeout'])->name('addendorsement');
Route::post('policy/endorsement/{policyId}/savedetails', 'Endorsement\EndorsementController@saveEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('saveendorsementdetails');

Route::post('policy/endorsement/{policyId}/list', 'Endorsement\EndorsementController@listEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('listendorsement');
Route::get('policy/endorsement/{policyId}/create', 'Endorsement\EndorsementController@createEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('createendorsement');

Route::get('policy/endorsement/{policyId}/editform/{endorsementId}', 'Endorsement\EndorsementController@editEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('editendorsement');

Route::post('policy/endorsement/{policyId}/edit/{endorsementId}', 'Endorsement\EndorsementController@updateEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updateendorsementdetails');
Route::get('policy/endorsement/{policyId}/delete/{endorsementId}', 'Endorsement\EndorsementController@deleteEndorsement')->middleware(['auth', 'short.cache','session.timeout'])->name('deleteendorsementdetails');

Route::get('policy/endorsement/{endId}/overview', 'Endorsement\EndorsementController@overviewEndorsement')->middleware(['auth', 'short.cache','session.timeout'])->name('overviewendorsement');

//ANNOUNCEMENT COMPLETE URL
Route::post('policy/endorsementrequst/{erId}/announcementupdate', 'Policy\PolicyController@updateannouncementStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('updateannouncementrequeststatus');

//END



Route::post('customer/{customerId}/policylisting', 'Customer\CustomerController@getPolicylistingData')->middleware(['auth', 'short.cache','session.timeout'])->name('policylisting');

Route::get('customer/allendorsementrequest', 'Endorsement\EndorsementController@viewAllEndorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('allendorsmentrequestlist');
Route::get('customer/addnewendorsementrequest', 'Endorsement\EndorsementController@newEndorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('addnewendorsementrequest');
Route::post('customer/savenewendorsementcrmrequest', 'Endorsement\EndorsementController@saveEndorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('savenewendorsementcrmrequest');
Route::get('customer/{requestid}/deleteendorsementcrmrequest', 'Endorsement\EndorsementController@deleteEndorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('deleteendorsementcrmrequest');
//Complaint related routes
Route::get('complaint/list/{status?}', 'Complaint\ComplaintController@listComplaints')->middleware(['auth', 'short.cache','session.timeout'])->name('complaintlist');
Route::get('complaint/addcomplaint', 'Complaint\ComplaintController@addComplaints')->middleware(['auth', 'short.cache','session.timeout'])->name('addcomplaint');

Route::post('complaint/savecomplaint', 'Complaint\ComplaintController@saveComplaintDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('savecomplaint');
Route::get('complaint/{complaintid}/editcomplaint', 'Complaint\ComplaintController@editComplaintForms')->middleware(['auth','session.timeout'])->name('editcomplaint');
Route::post('complaint/{complaintid}/updatecomplaint', 'Complaint\ComplaintController@updateComplaintDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updatecomplaint');
Route::get('complaint/{complaintid}/deletecomplaint', 'Complaint\ComplaintController@deleteComplaint')->middleware(['auth', 'short.cache','session.timeout'])->name('deletecomplaint');
Route::get('complaint/{complaintid}/overview', 'Complaint\ComplaintController@complaintOverview')->middleware(['auth', 'short.cache','session.timeout'])->name('complaintoverview');
Route::post('complaint/clientpolicies', 'Complaint\ComplaintController@getClientPolicies')->middleware(['auth', 'short.cache','session.timeout'])->name('clientpolicies');
Route::post('policy/{policyId}/changestatus', 'Policy\PolicyController@changePolicyStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('changepolicystatus');
Route::get('policy/claimlist', 'Claim\ClaimController@listClaim')->middleware(['auth', 'short.cache','session.timeout'])->name('claimlist');

Route::post('policy/addclaim', 'Claim\ClaimController@createClaim')->middleware(['auth', 'short.cache','session.timeout'])->name('addclaim');
Route::post('policy/claim/saveclaimdetails', 'Claim\ClaimController@saveClaimDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('saveclaimdetails');

Route::post('policy/{policyId}/claims', 'Policy\PolicyController@getClaimDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('getclaimdetails');
Route::get('claim/{claimId}/overviewclaim', 'Claim\ClaimController@claimOverviewDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('overviewclaim');

Route::post('claim/{claimid}/saveclaimant', 'Claim\ClaimController@saveClaimant')->middleware(['auth', 'short.cache','session.timeout'])->name('saveclaimant');
Route::post('claim/claimant/{claimantId}/removeclaimant', 'Claim\ClaimController@removeClaimant')->middleware(['auth', 'short.cache','session.timeout'])->name('removeclaimant');
Route::post('claim/claimant/{claimantId}/updateclaimant', 'Claim\ClaimController@updateClaimant')->middleware(['auth', 'short.cache','session.timeout'])->name('updateclaimant');
Route::post('claim/{claimId}/updatestatus', 'Claim\ClaimController@updateStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('updatestatus');
Route::post('claim/{claimId}/claimlogdata', 'Claim\ClaimController@logData')->middleware(['auth', 'short.cache','session.timeout'])->name('claimlogdata');

Route::post('claim/{claimId}/claimdocumentsave', 'Claim\ClaimController@documentSave')->middleware(['auth', 'short.cache','session.timeout'])->name('claimdocumentsave');
Route::post('claim/{claimId}/claimdocumentedit', 'Claim\ClaimController@documentEdit')->middleware(['auth', 'short.cache','session.timeout'])->name('claimdocumentedit');
Route::get('claim/{claimId}/claimdocumentdelete', 'Claim\ClaimController@deleteDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('claimdocumentdelete');

Route::get('claim/{claimId}/editclaim', 'Claim\ClaimController@editClaim')->middleware(['auth', 'short.cache','session.timeout'])->name('editclaim');

Route::post('claim/{claimId}/updateclaimdetails', 'Claim\ClaimController@updateClaimdetails')->middleware(['auth', 'short.cache','session.timeout'])->name('updateclaimdetails');

Route::post('claim/{claimId}/paymentdetails', 'Claim\ClaimController@paymentDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentdetails');
Route::post('claim/{claimId}/paymentadd', 'Claim\ClaimController@paymentAdd')->middleware(['auth', 'short.cache','session.timeout'])->name('claimpaymentadd');
Route::post('claim/{claimId}/claimreserveadd', 'Claim\ClaimController@reserveAmountAdd')->middleware(['auth', 'short.cache','session.timeout'])->name('claimreserveadd');

Route::post('claim/{claimId}/{historyId}/claimreservedelete', 'Claim\ClaimController@reserveAmountDelete')->middleware(['auth', 'short.cache','session.timeout'])->name('claimreservedelete');
Route::post('claim/{claimId}/{paymentId}/claimpaymentdelete', 'Claim\ClaimController@deductionAmountDelete')->middleware(['auth', 'short.cache','session.timeout'])->name('claimpaymentdelete');

Route::post('/taskreminder/add', 'Dashboard\DashboardController@addTaskReminder')->middleware(['auth', 'short.cache','session.timeout'])->name('addtaskreminder');
Route::get('/appointments', 'Dashboard\DashboardController@appointmentList')->middleware(['auth', 'short.cache','session.timeout'])->name('appointmentlist');

Route::post('/addappointment', 'Dashboard\DashboardController@appointmentAdd')->middleware(['auth', 'short.cache','session.timeout'])->name('addappointment');
Route::get('/deletenotification', 'Dashboard\DashboardController@deleteNotification')->middleware(['auth', 'short.cache','session.timeout'])->name('deletenotification');

Route::get('/salescrmlist', 'Dashboard\DashboardController@salesCrmList')->middleware(['auth', 'short.cache','session.timeout'])->name('salescrmlist');
Route::get('/dashboardcustomers', 'Dashboard\DashboardController@customerList')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardcustomers');
Route::get('/dashboardcustomerlist', 'Dashboard\DashboardController@dashboardCustomerlist')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardcustomerlist');
Route::get('/dashboardcomplaintlist/{status?}', 'Dashboard\DashboardController@dashboardComplaintList')->middleware(['auth','session.timeout'])->name('dashboardcomplaintlist');
Route::get('/dashboardendorsementlist/{status?}', 'Dashboard\DashboardController@dashboardEndorsementList')->middleware(['auth','session.timeout'])->name('dashboardendorsementlist');

Route::get('/dashboardfinancepolicylist/{status?}', 'Dashboard\DashboardController@dashboardFinancePolicyList')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardfinancepolicylist');
Route::get('/dashboardfinancepolicydetail', 'Dashboard\DashboardController@dashboardFinancePolicyDetail')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardfinancepolicydetail');

Route::get('/financeendorsementlist/{status?}', 'Dashboard\DashboardController@financeEndorsementList')->middleware(['auth', 'short.cache','session.timeout'])->name('financeendorsementlist');
Route::get('/financeendorsementDetails', 'Dashboard\DashboardController@financeEndorsementDetail')->middleware(['auth', 'short.cache','session.timeout'])->name('financeendorsementDetails');
Route::post('/endorsementissue', 'Endorsement\EndorsementController@endorsementIssue')->middleware(['auth', 'short.cache','session.timeout'])->name('issueendorsement');

Route::get('/technicalPolicyDetails', 'Dashboard\DashboardController@technicalPolicyDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('technicalPolicyDetails');

Route::post('policy/{policyid}/invoicegenerate', 'Invoice\InvoiceController@generatePolicyInvoice')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicegenerate');

Route::get('/invoice/list', 'Dashboard\DashboardController@invoiceList')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicelist');
Route::get('/invoice/{invoiceId}/overview', 'Invoice\InvoiceController@invoiceOverview')->middleware(['auth', 'short.cache','session.timeout'])->name('invoiceoverview');
Route::get('/invoice/{invoiceId}/overviewdetails', 'Invoice\InvoiceController@invoiceOverviewDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('invoiceoverviewdetails');
Route::post('/invoice/{invoiceId}/editinvoicedetails', 'Invoice\InvoiceController@updateInvoiceDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('editinvoicedetails');

Route::post('/invoice/{invoiceId}/savepayment', 'Invoice\InvoiceController@saveInvoicePayment')->middleware(['auth', 'short.cache','session.timeout'])->name('saveinvoicepayment');

Route::post('/invoice/{invoiceId}/listpayment', 'Invoice\InvoiceController@listPayments')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicepaymentlist');
Route::get('/invoice/{invoiceId}/removepayment/{paymentId}', 'Invoice\InvoiceController@deletePayment')->middleware(['auth', 'short.cache','session.timeout'])->name('deleteinvoicepayment');
Route::post('/invoice/{invoiceId}/loglist', 'Invoice\InvoiceController@listLog')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicelog');

Route::get('/invoice/payments', 'Dashboard\DashboardController@paymentList')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicepayment');

Route::post('/payments/customerinvoices', 'Invoice\InvoiceController@getAllInvoices')->middleware(['auth', 'short.cache','session.timeout'])->name('getcustomerinvoice');

Route::get('/leads', 'Dashboard\DashboardController@leadsDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('leads');

Route::post('/createevents', 'Dashboard\DashboardController@createEvents')->middleware(['auth', 'short.cache','session.timeout'])->name('createevents');
Route::post('/createappointments', 'Dashboard\DashboardController@createMultiDayEvents')->middleware(['auth', 'short.cache','session.timeout'])->name('createappointments');
Route::post('/deleteappointments', 'Dashboard\DashboardController@deleteAppointments')->middleware(['auth', 'short.cache','session.timeout'])->name('deleteappointments');

Route::get('/endorsementdetaillist', 'Dashboard\DashboardController@endorsementDetailList')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardendorsementdetaillist');

Route::get('/dashboardquoteslist', 'Dashboard\DashboardController@quoteDetailList')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardquoteslist');
Route::get('/dashboardrequestfilter/{rtype}/status/{status}', 'Dashboard\DashboardController@listCustomerRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('dashboardrequestfilter');

Route::get('/reports/sales/request', 'Report\SaleReportController@salesRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('salesrequest');
Route::post('/reports/sales/requestfilter', 'Report\SaleReportController@salesRequestFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('salesrequestfilter');
Route::get('/reports/sales/requestexport', 'Report\SaleReportController@salesRequestExport')->middleware(['auth','session.timeout'])->name('salesrequestexport');

Route::get('/reports/sales/lead', 'Report\SaleReportController@salesLeads')->middleware(['auth', 'short.cache','session.timeout'])->name('saleslead');
Route::post('/reports/sales/leadfilter', 'Report\SaleReportController@leadFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('leadfilter');
Route::get('/reports/sales/leadexport', 'Report\SaleReportController@leadExport')->middleware(['auth','session.timeout'])->name('leadexport');

Route::get('/reports/sales/customer', 'Report\SaleReportController@salesCustomer')->middleware(['auth', 'short.cache','session.timeout'])->name('salescustomer');
Route::post('/reports/sales/customerfilter', 'Report\SaleReportController@customerfilter')->middleware(['auth', 'short.cache','session.timeout'])->name('customerfilter');
Route::get('/reports/sales/customerexport', 'Report\SaleReportController@customerexport')->middleware(['auth','session.timeout'])->name('customerexport');

Route::post('customer/searchuser', 'Customer\CustomerController@searchUser')->middleware(['auth', 'short.cache','session.timeout'])->name('searchuser');

Route::get('reports/operation/request', 'Report\OperationReportController@operationRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('operationrequestreport');
Route::post('/reports/operation/requestfilter', 'Report\OperationReportController@operationRequestFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('requestfilter');
Route::get('/reports/operation/requestexport', 'Report\OperationReportController@requestExport')->middleware(['auth','session.timeout'])->name('requestexport');

Route::get('/reports/operation/complaint', 'Report\OperationReportController@policyComplaint')->middleware(['auth', 'short.cache','session.timeout'])->name('policycompliant');
Route::post('/reports/operation/complaintFilter', 'Report\OperationReportController@complaintFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('complaintfilter');
Route::get('/reports/operation/complaintexport', 'Report\OperationReportController@complaintExport')->middleware(['auth','session.timeout'])->name('complaintexport');

Route::get('/reports/operation/claimreport', 'Report\OperationReportController@claimReport')->middleware(['auth', 'short.cache','session.timeout'])->name('claimreport');
Route::post('/reports/operation/claimfilter', 'Report\OperationReportController@claimFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('claimfilter');
Route::get('/reports/operation/claimexport', 'Report\OperationReportController@claimExport')->middleware(['auth','session.timeout'])->name('claimexport');

Route::get('/reports/operation/endorsementreport', 'Report\OperationReportController@endorsementReport')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementreport');
Route::post('/reports/operation/endorsementfilter', 'Report\OperationReportController@endorsementFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementfilter');
Route::get('/reports/operation/endorsementexport', 'Report\OperationReportController@endorsementExport')->middleware(['auth','session.timeout'])->name('endorsementexport');

Route::get('/reports/technical/corporatepipelinereport', 'Report\technicalReportController@corporatepipelineReport')->middleware(['auth', 'short.cache','session.timeout'])->name('corporatepipelinereport');
Route::post('/reports/technical/pipelinefilter', 'Report\technicalReportController@corporatepipelineFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('pipelinefilter');
Route::get('/reports/technical/pipelineexport', 'Report\technicalReportController@pipelineExport')->middleware(['auth','session.timeout'])->name('pipelineexport');

Route::get('/reports/technical/productionreport', 'Report\technicalReportController@productionReport')->middleware(['auth', 'short.cache','session.timeout'])->name('productionreport');
Route::post('/reports/technical/productionfilter', 'Report\technicalReportController@productionFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('productionfilter');
Route::get('/reports/technical/productionexport', 'Report\technicalReportController@productionExport')->middleware(['auth','session.timeout'])->name('productionexport');

Route::get('/reports/technical/renewalreport', 'Report\technicalReportController@allrenewalReport')->middleware(['auth', 'short.cache','session.timeout'])->name('renewalreport');
Route::post('/reports/technical/renewalfilter', 'Report\technicalReportController@renewalFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('renewalfilter');
Route::get('/reports/technical/renewalexport', 'Report\technicalReportController@renewalExport')->middleware(['auth','session.timeout'])->name('renewalexport');
Route::get('/reports/technical/renewaldaysexport', 'Report\technicalReportController@renewalDaysExport')->middleware(['auth','session.timeout'])->name('renewaldaysexport');

Route::get('/reports/technical/quotesreport', 'Report\technicalReportController@quoteReport')->middleware(['auth', 'short.cache','session.timeout'])->name('quotesreport');
Route::post('/reports/technical/quotesfilter', 'Report\technicalReportController@quoteFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('quotesfilter');
Route::get('/reports/technical/quotesexport', 'Report\technicalReportController@quoteExport')->middleware(['auth','session.timeout'])->name('quotesexport');

Route::post('/finance/invoice/{invoiceId}/debtmanagement', 'Invoice\InvoiceController@debtManagementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('debtmanagement');
Route::get('/finance/invoice/{invoiceId}/debtnoticecall', 'Invoice\InvoiceController@debtNoticecall')->middleware(['auth', 'short.cache','session.timeout'])->name('debtnoticecall');
Route::post('/finance/invoice/{invoiceId}/savenoticecalldetails', 'Invoice\InvoiceController@saveDebtCall')->middleware(['auth', 'short.cache','session.timeout'])->name('savenoticecalldetails');

Route::get('/report/finance/invoicereport', 'Report\FinanceReportController@invoiceDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicereport');
Route::post('/report/finance/invoicefilter', 'Report\FinanceReportController@invoiceFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('invoicefilter');
Route::get('/report/finance/invoiceexport', 'Report\FinanceReportController@invoiceExport')->middleware(['auth','session.timeout'])->name('invoiceexport');

Route::get('/report/finance/collectionreport', 'Report\FinanceReportController@collectionDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('collectionreport');

Route::get('/report/finance/productionreport', 'Report\FinanceReportController@productionDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('financeproductionreport');
Route::post('/report/finance/productionreport', 'Report\FinanceReportController@productionFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('financeproductionfilter');
Route::get('/report/finance/productionreportexport', 'Report\FinanceReportController@productionExport')->middleware(['auth','session.timeout'])->name('productionreportexport');

Route::get('/report/finance/installment', 'Report\FinanceReportController@installmentDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('installmentreport');

Route::post('/report/finance/installment', 'Report\FinanceReportController@installmentFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('installmentfilter');

Route::get('/report/finance/installmentexport', 'Report\FinanceReportController@installmentExport')->middleware(['auth','session.timeout'])->name('installmentexport');

Route::get('/report/finance/postrequestreport', 'Report\FinanceReportController@postrequestDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('financepostrequestreport');
Route::post('/report/finance/postrequestreport', 'Report\FinanceReportController@postrequestFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('financepostrequestfilter');
Route::get('/report/finance/postrequestreportexport', 'Report\FinanceReportController@postrequestExport')->middleware(['auth','session.timeout'])->name('postrequestreportexport');

//RENEWAL REQUEST REPORT
Route::get('/report/renewalrequest', 'Report\OperationReportController@renewalrequestReport')->middleware(['auth', 'short.cache','session.timeout'])->name('reportrenewalrequest');

Route::post('/report/renewalrequestdata', 'Report\OperationReportController@renewalrequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('getrenewalrequestdata');
Route::get('/report/finance/renewalrequestexport', 'Report\OperationReportController@renewalrequestExport')->middleware(['auth','session.timeout'])->name('renewalrequestexport');

//END RENEWAL REQUEST

Route::get('customer/{customerId}/quotedisplay/{crmId}/{quoteId}', 'Quote\QuoteController@displayQuote')->middleware(['auth', 'short.cache','session.timeout'])->name('displayquote');

Route::get('customer/{customerId}/policy/{policyId}/scheduletask', 'Policy\PolicyController@createSchedule')->middleware(['auth', 'short.cache','session.timeout'])->name('createschedule');
Route::post('customer/{customerId}/policy/{policyId}/addscheduletask', 'Policy\PolicyController@saveSchedule')->middleware(['auth', 'short.cache','session.timeout'])->name('saveschedule');

/* * **************************************************IMPORT RELATED ROUTES********************************************************************************************** */

Route::get('/customerimport', 'ImportController@customerImport')->middleware(['auth', 'short.cache','session.timeout'])->name('customerimport');
Route::post('/customerdataimport', 'ImportController@customerDataImport')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdataimport');

Route::get('/policyimport', 'ImportController@policyImport')->middleware(['auth', 'short.cache','session.timeout'])->name('policyimport');
Route::post('/policydataimport', 'ImportController@policyDataImport')->middleware(['auth', 'short.cache','session.timeout'])->name('policydataimport');

Route::get('/installmentimport', 'ImportController@installmentImport')->middleware(['auth', 'short.cache','session.timeout'])->name('installmentimport');
Route::post('/installmentdataimport', 'ImportController@installmentDataImport')->middleware(['auth', 'short.cache','session.timeout'])->name('installmentdataimport');

Route::get('/claimimport', 'ImportController@claimImport')->middleware(['auth', 'short.cache','session.timeout'])->name('claimimport');
Route::post('/claimdataimport', 'ImportController@claimDataImport')->middleware(['auth', 'short.cache','session.timeout'])->name('claimdataimport');

Route::get('/customeragentupdate', 'ImportController@customerAgentUpdate')->middleware(['auth', 'short.cache','session.timeout'])->name('customeragentupdate');
Route::post('/customerdetailupdate', 'ImportController@customerAgentConnection')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdetailupdate');

Route::get('/requestimport', 'ImportController@requestImport')->middleware(['auth', 'short.cache','session.timeout'])->name('requestimport');
Route::post('/requestdataimport', 'ImportController@requestDataImport')->middleware(['auth', 'short.cache','session.timeout'])->name('requestdataimport');

Route::get('/policyexcel', 'ImportController@createpolicyExcel')->middleware(['auth', 'short.cache','session.timeout'])->name('policyexcel');

Route::post('/salespersondataimport', 'ImportController@customerSalespersonConnection')->middleware(['auth', 'short.cache','session.timeout'])->name('salespersondataimport');

/* * **************************************************IMPORT RELATED ROUTES END ********************************************************************************************** */

//Management board 

Route::get('/managementboard/{clearflag?}', 'Management\ManagementController@managementBoard')->middleware(['auth', 'short.cache','session.timeout'])->name('managementdashboard');
Route::post('/management/customerfilter', 'Management\ManagementController@customerFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('managementcustomerfilter');

Route::get('/managementboard/production/policy', 'Management\ManagementController@managementPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('managementpolicy');

//Setting routes

Route::get('/changePassword', 'SettingController@showChangePasswordForm');
Route::post('/changePassword', 'SettingController@changePassword')->name('changePassword');

//Comments routes
Route::post('customer/{customerId}/savesalescomments/{crmId}', 'Comments\CommentController@saveComments')->middleware(['auth', 'short.cache','session.timeout'])->name('savesalescomments');

Route::post('policy/{policyId}/saveoperationcomments/{requestId}', 'Comments\CommentController@saveEndorsementComments')->middleware(['auth', 'short.cache','session.timeout'])->name('saveendorsementcomments');

//Reminder mail related routes

Route::get('/remainder/mailform/{reminderId}', 'Dashboard\DashboardController@sendRemindermailForm')->middleware(['auth', 'short.cache','session.timeout'])->name('mailform');
Route::get('/remainder/sendform/{reminderId}', 'Dashboard\DashboardController@sendReminderMail')->middleware(['auth', 'short.cache','session.timeout'])->name('sendReminderMail');
// Comparison list creation related routes
Route::get('/customer/{customerId}/request/comparison/{crmId}', 'Quote\QuoteController@createComparisondoc')->middleware(['auth', 'short.cache','session.timeout'])->name('createcomparisondoc');

Route::post('/customer/{customerId}/request/comparisonpdf/{crmId}', 'Quote\QuoteController@createComparisonpdf')->middleware(['auth', 'short.cache','session.timeout'])->name('comparisonpdfdoc');

// Policy checklist related routes 

Route::get('/customer/policy/{policyId}/checklistform', 'Policy\PolicychecklistController@generateChecklistForm')->middleware(['auth', 'short.cache','session.timeout'])->name('checklistform');
Route::post('/customer/policy/savechecklistform', 'Policy\PolicychecklistController@saveChecklistForm')->middleware(['auth', 'short.cache','session.timeout'])->name('savechecklistform');

//Renewal report
// Route::get('/customer/renewalreport','Policy\PolicychecklistController@generateChecklistForm')->middleware(['auth', 'short.cache'])->name('checklistform');

Route::post('policy/crmrequest/{policyId}/updateinslyFlag/{requestId}', 'Policy\PolicyController@updateInslyFlag')->middleware(['auth', 'short.cache','session.timeout'])->name('updateinslyflag');
Route::post('policy/crmrequest/{policyId}/updateinvoiceFlag/{requestId}', 'Policy\PolicyController@updateInvoiceFlag')->middleware(['auth', 'short.cache','session.timeout'])->name('updateinvoiceflag');

Route::post('customer/{customerId}/changepolicyscheduleflag/{crmId}', 'Quote\QuoteController@changepolicyscheduleFlag')->middleware(['auth', 'short.cache','session.timeout'])->name('changepolicyscheduleflag');

Route::post('policy/crmrequest/changeconnectionflag/{requestId}', 'Policy\PolicyController@connectCrmRequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('changeconnectionflag');

Route::post('policy/endorsement/{Id}/uploaddocument', 'Endorsement\EndorsementController@uploadInvoice')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementinvoicesave');

Route::post('policy/endorsement/{Id}/updateendorsementstatus', 'Endorsement\EndorsementController@updateEndorsementStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('updateendorsementstatus');
Route::post('policy/endorsement/reject', 'Endorsement\EndorsementController@rejectEndorsement')->middleware(['auth', 'short.cache','session.timeout'])->name('rejectendorsement');

Route::post('policy/reject', 'Policy\PolicyController@rejectPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('rejectpolicy');

Route::get('finance/operationrequest', 'Dashboard\DashboardController@operationRequestlist')->middleware(['auth', 'short.cache','session.timeout'])->name('financeoperationrequest');

Route::post('customer/{customerId}/uploadbrokingslip/{crmId}', 'Quote\QuoteController@uploadbrokingSlip')->middleware(['auth', 'short.cache','session.timeout'])->name('uploadbrokingslip');

Route::post('customer/{requestid}/assignendorsementcrmrequest', 'Endorsement\EndorsementController@assignEndorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('assignndorsementcrmrequest');
Route::post('customer/{requestid}/assignsalescrmrequest', 'Endorsement\EndorsementController@assignSalesRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('assignsalescrmrequest');

Route::get('policy/incompleterequest', 'Dashboard\DashboardController@incompleteRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('incompleterequest');

Route::get('customer/{customerId}/crm/delete/{crmId}', 'Customer\CustomerController@removeCrmRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('removecrmrequest');

Route::post('customer/request/filter', 'Dashboard\DashboardController@requestFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('crmrequestfilter');

//Service call from dbroker.com.sa
Route::post('/dbroker/requestsave', 'Dbroker\DatasaveController@saveRequestForm')->name('dbrokerrequestsave');
Route::post('/dbroker/endorsementcommentsave', 'Dbroker\DatasaveController@saveEndorsementCommentDetails')->name('dbrokerendorsementcommentsave');
Route::post('/dbroker/endorsementstatuschange', 'Dbroker\DatasaveController@endorsementstatusChange')->name('dbrokerendorsementstatuschange');

Route::post('/dbroker/endorsementclientdocupload', 'Dbroker\DatasaveController@saveClientdocument')->name('endorsementclientdocupload');

Route::get('/dbroker/test', 'Dbroker\DatasaveController@testCurl')->name('test');
Route::post('/customerupdate', 'ImportController@updateCustomerInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('updateallcustomerinfo');
Route::post('/importnewleads', 'ImportController@importLeads')->middleware(['auth', 'short.cache','session.timeout'])->name('importnewleads');
//New changes for technical departments

Route::get('/renewalnoticiation/list/{action?}', 'Renewal\RenewalController@renewalnotificationList')->middleware(['auth', 'short.cache','session.timeout'])->name('renewalnotificationlist');
Route::post('/renewallistfilter', 'Renewal\RenewalController@renewalFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('renewallistdaysfilter');
Route::post('/saverenewalcrmrequest', 'Renewal\RenewalController@saveRenewalrequest')->middleware(['auth', 'short.cache','session.timeout'])->name('saverenewalcrmrequest');

Route::post('/policy/{policyId}/addsalesperson', 'Policy\PolicyController@addSalesPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('addSalesperson');
Route::post('/policy/removesalesperson', 'Policy\PolicyController@removepolicySalesPerson')->middleware(['auth', 'short.cache','session.timeout'])->name('removepolicySalesperson');

Route::get('/renewalrequest/list', 'Renewal\RenewalController@renewalrequestList')->middleware(['auth', 'short.cache','session.timeout'])->name('renewalrequestlist');

Route::get('/financeapprovedendorsementlist', 'Dashboard\DashboardController@financeapprovedEndorsementList')->middleware(['auth', 'short.cache','session.timeout'])->name('financeapprovedendorsementlist');
Route::get('/duplicateendorsementlist', 'ImportController@duplicateEndorsements')->middleware(['auth', 'short.cache','session.timeout'])->name('duplicateendorsementlist');

Route::get('policy/filter/{status}', 'Policy\PolicyController@listPolicyfilter')->middleware(['auth', 'short.cache','session.timeout'])->name('listpolicyfilter');
Route::get('policy/newclaim', 'Claim\ClaimController@newClaim')->middleware(['auth', 'short.cache','session.timeout'])->name('newclaim');
Route::get('customer/{customerId}/newrequest', 'Customer\CustomerController@newRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('newrequest');
Route::get('policy/newendorsementrequest', 'Endorsement\EndorsementController@addEndorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('newendorsementrequest');

Route::get('policy/edendorsement/{status?}', 'Endorsement\EndorsementController@endorsementList')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementlist');

Route::get('complaint/new', 'Complaint\ComplaintController@newComplaints')->middleware(['auth', 'short.cache','session.timeout'])->name('newcomplaint');

Route::post('customer/request/{requestid}/reciepient', 'Quote\QuoteController@addReciepient')->middleware(['auth', 'short.cache','session.timeout'])->name('savereciepient');

Route::get('customer/{customerId}/policy/list', 'Policy\PolicyController@getCustomerPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('getCustomerpolicy');
Route::post('policy/endorsement/{policyId}/savemultipledetails', 'Endorsement\EndorsementController@saveMultipleEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('savemultipleendorsementdetails');

Route::get('renewpdf', 'Invoice\InvoiceController@renewpdfcreation')->name('saverenewpdf');
//new link for management dashboard
Route::get('/managementboard/policy/active/{clearflag?}', 'Management\ManagementController@activePolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('activepolicy');

//New links for policy timeline
Route::post('/policy/{policyId}/timeline', 'Timeline\TimelineController@getTimelinedetails')->middleware(['auth', 'short.cache','session.timeout'])->name('policytimeline');
Route::get('/policy/{policyId}/downloadtimeline', 'Timeline\TimelineController@downloadTimelinedetails')->middleware(['auth', 'short.cache','session.timeout'])->name('downloadtimeline');

//New links for custmer timeline
Route::post('/customer/{customerId}/timeline/{year}', 'Timeline\TimelineController@customerTimeline')->middleware(['auth', 'short.cache','session.timeout'])->name('customertimeline');
Route::get('/customer/{customerId}/timeline/{year}', 'Timeline\TimelineController@customerTimeline')->middleware(['auth', 'short.cache','session.timeout'])->name('customertimelinefilter');

Route::get('/customer/{customerId}/downloadtimeline/{year}', 'Timeline\TimelineController@downloadCustomerTimelinedetails')->middleware(['auth', 'short.cache','session.timeout'])->name('downloadcustomertimeline');

/* * ************************************************** CUSTOMER DASHBOARD AREA ********************************************************************************************** */
Route::get('/client/policylist', 'Client\ClientController@getPolicyDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('customerpolicies');
Route::get('/clientdashboard', 'Client\ClientController@index')->middleware(['auth', 'short.cache','session.timeout'])->name('customerdashboard');
Route::get('client/claimlist', 'Client\ClientController@claimlist')->middleware(['auth', 'short.cache','session.timeout'])->name('customerclaimlist');
Route::get('client/complaintlist/{status?}', 'Client\ClientController@complaintList')->middleware(['auth', 'short.cache','session.timeout'])->name('customercomplaintlist');
Route::get('client/request/status/{status?}', 'Client\ClientController@listCustomerRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('customerrequestfilter');
Route::get('client/policyoverview/{policyId}', 'Client\ClientController@policyDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('clientpolicyoverview');
Route::post('client/policy/endorsement/{policyId}/list', 'Client\ClientController@listEndorsementDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('policyendorsement');
Route::post('client/endorsementrequest/policy/{policyId}', 'Client\ClientController@endorsementRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('clientendorsementrequest');

Route::get('client/crmrequest/{policyId}/overview/{requestId}', 'Client\ClientController@endorsementCrmRequestOverview')->middleware(['auth', 'short.cache','session.timeout'])->name('overviewcustomerendorsementrequest');
Route::post('client/{requestid}/assignowner', 'Client\ClientController@assignEndorsementRequestOwner')->middleware(['auth', 'short.cache','session.timeout'])->name('assignOwner');

Route::get('client/crmrequest/{clientId}/createrequest', 'Client\ClientController@createrequest')->middleware(['auth', 'short.cache','session.timeout'])->name('createrequest');
Route::post('client/crmrequest/{clientId}/saverequestdata', 'Client\ClientController@saverequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('saverequestinfo');

Route::get('client/{clientId}/profile', 'Client\ClientController@profileDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('profile');

Route::get('client/{clientId}/listusers', 'Client\ClientController@clientUsers')->middleware(['auth', 'short.cache','session.timeout'])->name('listusers');

Route::post('client/userdelete', 'Client\ClientController@userdelete')->middleware(['auth', 'short.cache','session.timeout'])->name('userdelete');
Route::post('client/useractivate', 'Client\ClientController@activateUser')->middleware(['auth', 'short.cache','session.timeout'])->name('activateuser');

Route::get('client/adduser', 'Client\ClientController@userAddform')->middleware(['auth', 'short.cache','session.timeout'])->name('userform');
Route::post('client/saveuserdata', 'Client\ClientController@saveUserData')->middleware(['auth', 'short.cache','session.timeout'])->name('saveuserform');
/* * ************************************************** CUSTOMER DASHBOARD END ********************************************************************************************** */

/* * ************************************************** FINANCE ACCOUNT PERIOD LOCK ********************************************************************************************** */
Route::get('finance/createfinanceperiodlock/{period?}', 'SettingController@getPeriodlockForm')->middleware(['auth', 'short.cache','session.timeout'])->name('setperiodlock');
Route::post('finance/savefinanceperiod', 'SettingController@saveFinanceperiods')->middleware(['auth', 'short.cache','session.timeout'])->name('savefinanceperiods');
Route::get('finance/addaccountingyear', 'SettingController@addAccountingyear')->middleware(['auth', 'short.cache','session.timeout'])->name('addaccountingyear');
Route::get('finance/getperioddetails', 'SettingController@getPeriodDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('getperioddetails');
Route::get('finance/checklock', 'SettingController@checkFinancelock')->middleware(['auth', 'short.cache','session.timeout'])->name('checklock');
/* * ************************************************** FINANCE ACCOUNT PERIOD LOCK ********************************************************************************************** */


/* * ************************************************** SALESPERSON COMMISSION APPROVE ********************************************************************************************** */
Route::get('active/policies', 'Report\FinanceReportController@activePoliciesDetails')->name('activepolicies');
Route::get('/commissionlisting', 'Management\ManagementController@listCommisionData')->middleware(['auth', 'short.cache','session.timeout'])->name('commissionlisting');

Route::post('/updatesalesperson', 'Management\ManagementController@updateSalesperson')->middleware(['auth', 'short.cache','session.timeout'])->name('updatesalesperson');
Route::post('/approvesaleperson/{commissionId}', 'Management\ManagementController@approveSalesperson')->middleware(['auth', 'short.cache','session.timeout'])->name('approvesaleperson');
Route::post('/rejectsaleperson', 'Management\ManagementController@rejectSalesperson')->middleware(['auth', 'short.cache','session.timeout'])->name('rejectsaleperson');

Route::get('/management/commissionlisting', 'Management\ManagementController@listmanagementCommisionData')->middleware(['auth', 'short.cache','session.timeout'])->name('manangementcommissionlisting');

/* * ************************************************** SALESPERSON COMMISSION APPROVE ********************************************************************************************** */
/* * ************************************************** MALPRACTITIONER REQUEST AREA ********************************************************************************************** */
Route::get('malpractitioner/{customerId}/newrequest', 'Malpractitioner\MalpractitionerController@newRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('malpractitionernewrequest');
Route::post('malpractitioner/{customerId}/savedata', 'Malpractitioner\MalpractitionerController@saveRequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('savemalpractitionerrequest');
Route::get('malpractitioner/{customerId}/listAllRequest', 'Malpractitioner\MalpractitionerController@listPractitionerReq')->middleware(['auth', 'short.cache','session.timeout'])->name('listallmalrequest');
Route::get('malpractitioner/{requestId}/requestoverview', 'Malpractitioner\MalpractitionerController@overview')->middleware(['auth', 'short.cache','session.timeout'])->name('requestoverview');
Route::get('malpractitioner/{customerId}/uploadmalpracisedoc/{requestId}', 'Malpractitioner\MalpractitionerController@uploaddocumentform')->middleware(['auth', 'short.cache','session.timeout'])->name('uploaddocumentform');
Route::post('malpractitioner/{customerId}/savedocuments/{requestId}', 'Malpractitioner\MalpractitionerController@malpracttionerCrmDocumentSave')->middleware(['auth', 'short.cache','session.timeout'])->name('savemalpractitionerdoc');
Route::post('malpractitioner/{customerId}/deletedocuments/{requestId}', 'Malpractitioner\MalpractitionerController@malpractitionerCrmDocumentDelete')->middleware(['auth', 'short.cache','session.timeout'])->name('deletemalpractitionerdoc');
Route::post('customer/{customerId}/savemalpractitionercomments/{crmId}', 'Malpractitioner\MalpractitionerController@saveComments')->middleware(['auth', 'short.cache','session.timeout'])->name('savemalpractitionercomments');
Route::post('customer/{customerId}/uploadquote/{crmId}', 'Malpractitioner\MalpractitionerController@uploadmalpractitionerQuote')->middleware(['auth', 'short.cache','session.timeout'])->name('uploadmalpractitionerquote');
Route::post('customer/{customerId}/updatestatus/{crmId}', 'Malpractitioner\MalpractitionerController@updateStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('malpractitionercrmstatusedit');
Route::get('malpractitioner/{customerId}/policyform/{requestId}/{quoteId}', 'Policy\PolicyController@addMalpractitionerPolicy')->middleware(['auth', 'short.cache','session.timeout'])->name('addmalpracisepolicy');

Route::post('customer/{requestid}/assignmprrequest', 'Malpractitioner\MalpractitionerController@assignMalRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('assignmalpracticerequest');
Route::get('malpractitioner/request/{requestId}/editform', 'Malpractitioner\MalpractitionerController@editMprRequestform')->middleware(['auth', 'short.cache','session.timeout'])->name('editmalpractitionerrequestform');
Route::post('malpractitioner/request/{requestId}/editmalpractitionerrequest', 'Malpractitioner\MalpractitionerController@editMprRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('editmalpractitionerrequest');

Route::get('malpractitioner/listassignedmprrequest', 'Malpractitioner\MalpractitionerController@listAssignedPractitionerReq')->middleware(['auth', 'short.cache','session.timeout'])->name('listassignedmalrequest');

Route::get('malpractitioner/create/malpraciserequest', 'Malpractitioner\MalpractitionerController@createrequestform')->middleware(['auth', 'short.cache','session.timeout'])->name('newmalpraciserequest');
Route::post('malpractitioner/save/malpraciserequest', 'Malpractitioner\MalpractitionerController@saveMprRequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('savemprrequest');
Route::get('malpractitioner/delete/malpraciserequest/{requestId}/{customerId}', 'Malpractitioner\MalpractitionerController@removeMprRequestData')->middleware(['auth', 'short.cache','session.timeout'])->name('removemprrequest');
/* * ************************************************** MALPRACTITIONER REQUEST AREA ********************************************************************************************** */

/* * ************************************************** COLLECTION AREA ********************************************************************************************** */
Route::post('finance/collection/payments', 'Collection\CollectionController@collectionfilter')->middleware(['auth', 'short.cache','session.timeout'])->name('collectiondatafilter');
Route::get('finance/collection/filter', 'Collection\CollectionController@collectionfilterform')->middleware(['auth', 'short.cache','session.timeout'])->name('collectionfilterform');
Route::get('finance/collection/export', 'Collection\CollectionController@collectionExport')->middleware(['auth', 'short.cache','session.timeout'])->name('collectionexport');
Route::get('finance/collection/exportpdf', 'Collection\CollectionController@collectionExportPdf')->middleware(['auth', 'short.cache','session.timeout'])->name('collectionexportpdf');
Route::get('finance/collection/customer', 'Collection\CollectionController@customerCollectionData')->middleware(['auth', 'short.cache','session.timeout'])->name('customercollectons');
Route::get('finance/collection/listopenbalance', 'Collection\CollectionController@listOpenBalanceEntry')->middleware(['auth', 'short.cache','session.timeout'])->name('openbalancelist');
Route::get('finance/collection/paymentlist', 'Collection\CollectionController@listpayments')->middleware(['auth', 'short.cache','session.timeout'])->name('listpayments');
Route::post('finance/collection/deletebalancesheetentry', 'Collection\CollectionController@deleteBalancesheet')->middleware(['auth', 'short.cache','session.timeout'])->name('deletebalancesheetentry');
Route::get('finance/collection/paymententryform', 'Collection\CollectionController@paymententryForm')->middleware(['auth', 'short.cache','session.timeout'])->name('paymententryform');
Route::post('finance/collection/savepaymententry', 'Collection\CollectionController@savepaymentEntry')->middleware(['auth', 'short.cache','session.timeout'])->name('savepayment');
Route::get('finance/collection/openbalanceentryform', 'Collection\CollectionController@openbalanceentryForm')->middleware(['auth', 'short.cache','session.timeout'])->name('openbalanceentryform');
Route::post('finance/collection/saveopenbalanceentry', 'Collection\CollectionController@saveopenbalanceEntry')->middleware(['auth', 'short.cache','session.timeout'])->name('saveopenbalanceentry');

Route::post('finance/collection/openbalancefilter', 'Collection\CollectionController@openBalanceFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('openbalancefilter');
Route::post('policy/getaccountnumber', 'Collection\CollectionController@getPolicyaccount')->middleware(['auth', 'short.cache','session.timeout'])->name('getpolicyaccountnumber');
Route::post('finance/collection/paymentfilter', 'Collection\CollectionController@paymentFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentfilter');

/* * ************************************************** COLLECTION AREA ********************************************************************************************** */
/* * ************************************************** Multiple saleperson approve/disapprove area ********************************************************************************************** */
Route::post('management/multiple/salesperson/approve', 'Management\ManagementController@approveMultiplesaleperson')->middleware(['auth', 'short.cache','session.timeout'])->name('approvemultiplesaleperson');
Route::post('management/multiple/salesperson/reject', 'Management\ManagementController@rejectMultiplesaleperson')->middleware(['auth', 'short.cache','session.timeout'])->name('rejectmultiplesaleperson');
/* * ************************************************** Multiple saleperson approve/disapprove area ********************************************************************************************** */

/* * ************************************************** PRODUCTION CONFIRMATION RELATED ROUTES ********************************************************************************************** */
Route::get('confirmation/technicalview', 'Confirmation\ConfirmationController@getTechnicalConfirmView')->middleware(['auth', 'short.cache','session.timeout'])->name('technicalconfirmview');
Route::post('confirmation/save/technical', 'Confirmation\ConfirmationController@saveTechnicalConfirmDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('savetechnicalconfirmdetails');
Route::get('confirmation/technical/list', 'Confirmation\ConfirmationController@getConfirmationlist')->middleware(['auth', 'short.cache','session.timeout'])->name('technicalconfirmationlist');

Route::post('confirmation/technical/confirm/year', 'Confirmation\ConfirmationController@getYearlyConfirmationlist')->middleware(['auth', 'short.cache','session.timeout'])->name('yearlyconfirmationlist');

Route::post('confirmation/technical/confirm/details', 'Confirmation\ConfirmationController@getConfirmationdetails')->middleware(['auth', 'short.cache','session.timeout'])->name('getconfirmationdetails');
Route::get('request/technical/filter/{year}/{month}/{status}', 'Confirmation\ConfirmationController@getRequestDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('getrequestfilter');

Route::get('confirmation/operationview', 'Confirmation\ConfirmationController@getOperationConfirmView')->middleware(['auth', 'short.cache','session.timeout'])->name('operationconfirmview');
Route::post('confirmation/save/operation', 'Confirmation\ConfirmationController@saveOperationConfirmDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('saveoperationconfirmdetails');
Route::get('confirmation/operation/list', 'Confirmation\ConfirmationController@getOperationConfirmationlist')->middleware(['auth', 'short.cache','session.timeout'])->name('operationconfirmationlist');

Route::post('confirmation/operation/confirm/year', 'Confirmation\ConfirmationController@getOperationYearlyConfirmationlist')->middleware(['auth', 'short.cache','session.timeout'])->name('yearlyoperationconfirmationlist');

Route::post('confirmation/operation/confirm/details', 'Confirmation\ConfirmationController@getOperationConfirmationdetails')->middleware(['auth', 'short.cache','session.timeout'])->name('getoperationconfirmationdetails');
Route::get('request/operation/filter/{year}/{month}/{status}', 'Confirmation\ConfirmationController@getOperationRequestDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('getoperationrequestfilter');
Route::get('download/{month}/{year}/{filename}/{type}', 'Confirmation\ConfirmationController@downloadmonthlyproduction')->middleware(['auth', 'short.cache','session.timeout'])->name('downloadmonthlyproduction');
/* * ************************************************** PRODUCTION CONFIRMATION RELATED ROUTES ********************************************************************************************** */
/* * ************************************************** IMPORT RELATED ROUTES ********************************************************************************************** */



Route::post('/importnewendorsement', 'ImportController@endorsementImport')->middleware(['auth', 'short.cache','session.timeout'])->name('importnewendorsement');

/* * ************************************************** IMPORT RELATED ROUTES ********************************************************************************************** */
/* * ************************************************** PAYMENT RELATED ROUTES ********************************************************************************************** */



Route::get('/payment/add', 'Payment\PaymentController@addform')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentaddform');

Route::post('/payment/save', 'Payment\PaymentController@savePayment')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentsave');

Route::post('/payment/getcustomer', 'Payment\PaymentController@getCustomer')->middleware(['auth', 'short.cache','session.timeout'])->name('findcustomer');

Route::get('/payment/list', 'Payment\PaymentController@listpayments')->middleware(['auth', 'short.cache','session.timeout'])->name('allpaymentlist');
Route::post('/payment/filter', 'Payment\PaymentController@paymentFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentfilter');
Route::post('/payment/approve', 'Payment\PaymentController@approveBalancesheet')->middleware(['auth', 'short.cache','session.timeout'])->name('approvepayment');
Route::post('/payment/edit', 'Payment\PaymentController@editPaymentdetails')->middleware(['auth', 'short.cache','session.timeout'])->name('editpayment');

/* * ************************************************** PAYMENT RELATED ROUTES ********************************************************************************************** */

/* * ************************************************** SLA RELATED ROUTES ********************************************************************************************** */
Route::post('/sla/finance/details', 'SLA\SlaController@getSlaDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('financesladetails');
Route::get('/slaexport/finance/{month1?}/{year?}/{month2}', 'SLA\SlaController@exportSlaDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('financeslaexport');
//Route::get('/slaexport/finance','SLA\SlaController@exportSlaDetails')->middleware(['auth', 'short.cache'])->name('financeslaexport');


/* * ************************************************** SLA RELATED ROUTES ********************************************************************************************** */

/* * ************************************************** LIFE RELATED ROUTES ********************************************************************************************** */

Route::post('policy/{policyId}/invoice/save', 'Policy\PolicyController@savePolicyinvoice')->middleware(['auth', 'short.cache','session.timeout'])->name('savepolicyinvoice');
Route::post('policy/{policyId}/invoice/edit', 'Policy\PolicyController@editPolicyinvoice')->middleware(['auth', 'short.cache','session.timeout'])->name('editpolicyinvoice');

Route::get('reports/operation/life/requestlife', 'Report\OperationReportController@operationLifeRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('operationliferequest');
Route::post('/reports/operation/life/requestlifefilters', 'Report\OperationReportController@operationLifeRequestFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('operationliferequestfilter');
Route::get('/reports/operation/life/requestlifeexports', 'Report\OperationReportController@requestLifeExport')->middleware(['auth', 'short.cache','session.timeout'])->name('operationrequestlifeexport');

/* * ************************************************** LIFE RELATED ROUTES ********************************************************************************************** */


/* * ************************************************** ENDORSEMENT DELETE ********************************************************************************************** */

Route::post('endorsement/bulkdelete', 'ImportController@deleteEndorsement')->middleware(['auth', 'short.cache','session.timeout'])->name('endorsementbulkdelete');
/* * ************************************************** ENDORSEMENT DELETE ********************************************************************************************** */
/* * ************************************************** QUOTES DELETE ********************************************************************************************** */
Route::get('customer/{customerId}/crmrequest/{Id}/quote/{quoteId}/delete', 'Quote\QuoteController@deleteQuote')->middleware(['auth', 'short.cache','session.timeout'])->name('quotedelete');
/* * ************************************************** QUOTES DELETE ********************************************************************************************** */
/* * ************************************************** LEADS IMPORT ********************************************************************************************** */
Route::get('leads/import/form', 'ImportController@leadDataImportForm')->middleware(['auth', 'short.cache','session.timeout'])->name('leadsimportform');
Route::post('leads/import/save', 'ImportController@leadDataImport')->middleware(['auth', 'short.cache','session.timeout'])->name('leadsimport');
/* * ************************************************** LEADS IMPORT ********************************************************************************************** */

/* * ************************************************** INSURER UPDATE  ********************************************************************************************** */

Route::post('customer/{customerid}/editpreferedinsurer/{requestId}', 'Quote\QuoteController@editPreferedInsurer')->middleware(['auth', 'short.cache','session.timeout'])->name('crmrequestinsureredit');
Route::get('crmrequest/{requestId}/deletepreferedinsurer/{preferedId}', 'Quote\QuoteController@deletePreferedInsurer')->middleware(['auth', 'short.cache','session.timeout'])->name('deletepreferedinsurer');

/* * ************************************************** INSURER UPDATE ********************************************************************************************** */
/* * ************************************************** ALL POLICY EXPORT ********************************************************************************************** */
Route::get('reports/all/policy', 'Report\technicalReportController@allpolicyList')->middleware(['auth', 'short.cache','session.timeout'])->name('allpolicyreportlist');
Route::post('/reports/all/policy/filter', 'Report\technicalReportController@policyFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('allpolicyreportfilter');
Route::get('/reports/all/policy/policyexports', 'Report\technicalReportController@policyExport')->middleware(['auth', 'short.cache','session.timeout'])->name('allpolicyexport');

/* * ************************************************** ALL POLICY EXPORT ********************************************************************************************** */
/* * ************************************************** COMPLAINT DOCUMENT UPLOAD ********************************************************************************************** */
Route::post('complaint/{complaintId}/complaintdocumentsave', 'Complaint\ComplaintController@complaintdocumentSave')->middleware(['auth', 'short.cache','session.timeout'])->name('complaintdocumentsave');
Route::post('complaint/{complaintId}/complaintdocumentedit', 'Complaint\ComplaintController@complaintdocumentEdit')->middleware(['auth', 'short.cache','session.timeout'])->name('complaintdocumentedit');
Route::get('complaint/{complaintId}/complaintdocumentdelete', 'Complaint\ComplaintController@deleteComplaintDocument')->middleware(['auth', 'short.cache','session.timeout'])->name('complaintdocumentdelete');
/* * ************************************************** COMPLAINT DOCUMENT UPLOAD ********************************************************************************************** */

/* * ************************************************** ACTIVITY RELATED ROUTES ********************************************************************************************** */
Route::get('activity/createform', 'Activity\ActivityController@activityForm')->middleware(['auth', 'short.cache','session.timeout'])->name('activitycreateform');
Route::get('activity/calendar', 'Activity\ActivityController@activityCalendarPage')->middleware(['auth', 'short.cache','session.timeout'])->name('activitycalendar');
Route::post('activity/calendaractions/{method}', 'Activity\ActivityController@activityCalendar')->middleware(['auth', 'short.cache','session.timeout'])->name('activitycalendaractions');
Route::post('activity/editevent', 'Activity\ActivityController@editActivity')->middleware(['auth', 'short.cache','session.timeout'])->name('editactivity');

Route::get('activity/event/list/{userId?}', 'Activity\ActivityController@listEvent')->middleware(['auth', 'short.cache','session.timeout'])->name('listactivity');

Route::get('activity/getActivitylist', 'Activity\ActivityController@getUserevents')->middleware(['auth', 'short.cache','session.timeout'])->name('getactivitydetails');
Route::get('activity/filter', 'Activity\ActivityController@userEventFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('activityfilter');
Route::post('activity/saveevent', 'Activity\ActivityController@saveActivity')->middleware(['auth', 'short.cache','session.timeout'])->name('saveactivity');
Route::post('activity/editstatus', 'Activity\ActivityController@editStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('editeventstatus');
Route::get('activity/details/export', 'Activity\ActivityController@exportActivitylist')->middleware(['auth', 'short.cache','session.timeout'])->name('exportactivity');

/* * ************************************************** ACTIVITY RELATED ROUTES ********************************************************************************************** */


Route::get('/reports/technical/request', 'Report\technicalReportController@conversionRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionreport');
Route::post('/reports/technical/conversionfilter', 'Report\technicalReportController@conversionFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionfilter');
Route::get('/reports/technical/conversionexport', 'Report\technicalReportController@conversionRequestExport')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionExport');
//Auth::routes();

/* * ************************************************** PUBLIC LEAD ADDING FORM ********************************************************************************************** */
Route::get('Lead/create/{id}', 'Customer\CustomerController@addNewLeads')->name('createlead');
Route::post('Lead/save', 'Customer\CustomerController@saveLead')->name('savelead');

/* * ************************************************** PUBLIC LEAD ADDING FORM ********************************************************************************************** */

/* * ************************************************** SALES TARGET DASHBOARD START********************************************************************************************** */
Route::get('sales/targetdetails', 'Salesperson\targetController@targetdashboardInfo')->middleware(['auth', 'short.cache','session.timeout'])->name('salestargetboard');

Route::post('/sales/target/details', 'Salesperson\targetController@getSalestargets')->middleware(['auth', 'short.cache','session.timeout'])->name('salestargetdetails');
//Route::get('/sales/target/exports','Salesperson\targetController@generateExcelandExport')->middleware(['auth', 'short.cache'])->name('salestargetexports');
Route::get('/sales/target/exports/{month1?}/{year?}/{month2}', 'Salesperson\targetController@generateExcelandExport')->middleware(['auth', 'short.cache','session.timeout'])->name('salestargetexports');
/* * ************************************************** SALES TARGET DASHBOARD END ********************************************************************************************** */
/* * ************************************************** PUBLIC DASHBOARD START********************************************************************************************** */
Route::get('sales/publicdashboardbor', 'Publicdashboard\PublicdashboardController@salesdashboardborData')->name('salespublicdashboardbor');
Route::get('sales/publicdashboardpremium', 'Publicdashboard\PublicdashboardController@salesdashboardpremiumData')->name('salespublicdashboardpremium');
Route::get('sales/publicdashboardrequest', 'Publicdashboard\PublicdashboardController@salesrequestcountData')->name('salespublicdashboardrequest');

Route::get('technical/publicdashboard', 'Publicdashboard\PublicdashboardController@technicalboard')->name('salespublicdashboardrequest');

Route::get('operation/publicdashboard', 'Publicdashboard\PublicdashboardController@operationboard')->name('operationdashboard');

/* * ************************************************** PUBLIC DASHBOARD END ********************************************************************************************** */

Route::post('/crmrequest/{requestId}/saveunderissuance', 'Quote\QuoteController@saveunderissuanceStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('saveunderissuancestatus');
Route::get('/claimfilter/status/{status?}', 'Claim\ClaimController@claimList')->middleware(['auth', 'short.cache','session.timeout'])->name('customerclaimfilter');
Route::get('/clientclaimfilter/status/{status}', 'Client\ClientController@claimFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('clientclaimfilter');

/* * ************************************************** SAMA REPORT START********************************************************************************************** */
Route::get('/report/sama/samareport', 'Report\SamaReportController@samareportDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('samareport');
Route::post('/report/sama/samareport', 'Report\SamaReportController@samareportFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('samareportfilter');

/* * ************************************************** SAMA REPORT END********************************************************************************************** */
/* * ************************************************** USER CREATION URL********************************************************************************************** */
Route::get('user/createform', 'Client\ClientController@createuserform')->name('adduser');
Route::post('user/savecustomeruserdata', 'Client\ClientController@saveCustomeruserData')->name('savecustomeruserdata');
/* * ************************************************** USER CREATION URL********************************************************************************************** */
/* * ************************************************** TECHNICAL CONVERTION REPORT START********************************************************************************************** */
Route::get('/reports/technical/convertionratioform', 'Report\technicalReportController@conversionratioDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionratioreport');

Route::post('/reports/technical/convertionratioexport', 'Report\technicalReportController@conversionratioFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionratioexport');
/* * ************************************************** TECHNICAL CONVERTION REPORT END********************************************************************************************** */

/* * ************************************************** MINISTRY OF EVENT ENDORSEMENT ADDING PAGE********************************************************************************************** */
Route::get('/endorsement/request/{customerid}/create', 'Client\ClientController@createrequestform')->name('clientendorsementreqcreation');
Route::post('/endorsement/clientrequest/save', 'Client\ClientController@saveclientendorsementrequest')->name('clientendorsementreqsave');
/* * ************************************************** MINISTRY OF EVENT ENDORSEMENT ADDING PAGE END********************************************************************************************** */
/* * ************************************************** TECHNICAL PORTFOLIO HANDLING AREA********************************************************************************************** */

Route::get('/technical/protfolio/targetpremium', 'PortfolioController@index')->middleware(['auth', 'short.cache','session.timeout'])->name('technicalportfoliodisplay');

Route::post('/technical/protfolio/premium/filter', 'PortfolioController@premiumfilter')->middleware(['auth', 'short.cache','session.timeout'])->name('premiumportfolio');

Route::post('/technical/protfolio/insurer/{month1}/{month2}/{year}/details', 'PortfolioController@getInsurerwisepremiumDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('insurerportfolio');

Route::post('/technical/protfolio/renewal/{month1}/{month2}/{year}/details', 'PortfolioController@getrenewalsDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('renewalportfolio');
Route::post('/technical/protfolio/conversionratio/{month1}/{month2}/{year}/details', 'PortfolioController@conversionratioDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionportfolio');
Route::post('/technical/protfolio/saleperformance/{quarter}/details', 'PortfolioController@salesperformancedetails')->middleware(['auth', 'short.cache','session.timeout'])->name('saleperformanceportfolio');

Route::post('/technical/protfolio/premium/export', 'PortfolioController@exportpremiumtargetData')->middleware(['auth', 'short.cache','session.timeout'])->name('premiumportfolioexport');
Route::post('/technical/protfolio/revenue/export', 'PortfolioController@exportrevenueData')->middleware(['auth', 'short.cache','session.timeout'])->name('revenueportfolioexport');
Route::post('/technical/protfolio/diversification/export', 'PortfolioController@exportdiversificationData')->middleware(['auth', 'short.cache','session.timeout'])->name('diversificationportfolioexport');
Route::post('/technical/protfolio/renewal/export', 'PortfolioController@exportrenewalData')->middleware(['auth', 'short.cache','session.timeout'])->name('renewalportfolioexport');
Route::post('/technical/protfolio/conversionratio/export', 'PortfolioController@exportconversionratioData')->middleware(['auth', 'short.cache','session.timeout'])->name('conversionratioportfolioexport');
Route::post('/technical/protfolio/saleperformance/export', 'PortfolioController@exportsalesperformanceData')->middleware(['auth', 'short.cache','session.timeout'])->name('salesperformanceportfolioexport');
Route::post('/technical/protfolio/insurer/export', 'PortfolioController@exportinsurerratioData')->middleware(['auth', 'short.cache','session.timeout'])->name('insurerportfolioexport');

/* * ************************************************** TECHNICAL PORTFOLIO HANDLING AREA END********************************************************************************************** */

Route::get('customer/getLeaddata/{type}', 'Customer\CustomerController@getLeadData')->middleware(['auth', 'short.cache','session.timeout'])->name('getleaddata');
Route::get('/inactiveleads', 'Dashboard\DashboardController@inActiveleadsDetails')->middleware(['auth', 'short.cache','session.timeout'])->name('inactiveleads');
Route::post('/change/leadstatus', 'Customer\CustomerController@changeLeadStatus')->middleware(['auth', 'short.cache','session.timeout'])->name('changeleadstatus');

/* * ************************************************** USER CREATION URL********************************************************************************************** */
Route::get('employee/employeeform', 'Client\ClientController@createemployeeform')->name('addemployee');
Route::post('employee/savecustomeruserdata', 'Client\ClientController@saveEmployeeData')->name('saveemployeedata');
/* * ************************************************** USER CREATION URL********************************************************************************************** */

/* * ************************************************** AGEING REPORT URL********************************************************************************************** */
Route::get('ageing/report/form', 'AgeingreportController@index')->middleware(['auth'])->name('ageingreport');
Route::post('ageing/report/export', 'AgeingreportController@exportAgeingreport')->middleware(['auth','session.timeout'])->name('exportageingreport');

Route::post('collection/clientpoliciesaccountnumber', 'Collection\CollectionController@getClientPoliciesaccountnumber')->middleware(['auth', 'short.cache','session.timeout'])->name('clientpoliciesaccountnumber');

/* * ************************************************** AGEING REPORT URL********************************************************************************************** */

/* * ************************************************** CONTACTS REPORT URL START********************************************************************************************** */
Route::get('contacts/report/form', 'Report\SaleReportController@contactreportform')->middleware(['auth', 'short.cache','session.timeout'])->name('contactsreport');
Route::post('contacts/report/filter', 'Report\SaleReportController@contactlistfilter')->middleware(['auth', 'short.cache','session.timeout'])->name('contactlistfilter');
Route::get('contacts/report/contactsexport', 'Report\SaleReportController@contactsExport')->middleware(['auth','session.timeout'])->name('contactexport');
/* * ************************************************** CONTACTS REPORT URL END********************************************************************************************** */

/* * ************************************************** PAYMENT IMPORT URL START********************************************************************************************** */
Route::get('/payment/importform', 'PaymentimportController@paymentImportform')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentimportform');
Route::post('/payment/paymentsave', 'PaymentimportController@importpaymentdata')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentimportsave');
Route::get('/payment/sampletemplate', 'PaymentimportController@downloadSampletemplate')->middleware(['auth', 'short.cache','session.timeout'])->name('paymentsampletemplate');
/* * ************************************************** PAYMENT IMPORT URL END********************************************************************************************** */

Route::post('/forgotpassword', 'UserController@forgotpassword')->name('forgotpassword');
/* * ************************************************** MONTHLY INVOICE REQUEST URL START********************************************************************************************** */
Route::post('policy/endorsementrequst/{erId}/monthlyinvoiceupdate', 'Policy\PolicyController@updatemonthlyinvoiceRequest')->middleware(['auth', 'short.cache','session.timeout'])->name('updatemonthlyinvoicerequest');
/* * ************************************************** MONTHLY INVOICE REQUEST URL END********************************************************************************************** */
/* * ************************************************** EXPORT LOG FILTER START********************************************************************************************** */
Route::get('/exportlog/filterform', 'ExportlogController@Index')->middleware(['auth', 'CheckUserManagementRole','session.timeout'])->name('exportlogfilterform');
Route::post('/exportlog/exportlogfilter', 'ExportlogController@exportlogfilter')->middleware(['auth', 'CheckUserManagementRole','session.timeout'])->name('exportlogfiltersubmit');
Route::get('exportlog/file/{filename}/download', 'ExportlogController@exportfiledownload')->middleware(['auth', 'CheckUserManagementRole','session.timeout'])->name('getexportedfile');
Route::get('/exportlog/export', 'ExportlogController@export')->middleware(['auth', 'CheckUserManagementRole','session.timeout'])->name('exportlogexport');

/**************************************************** EXPORT LOG FILTER END***********************************************************************************************/

/* * ************************************************** Revenue details dashboard********************************************************************************************** */

Route::get('/sales/revenueanalysis', 'RevenueAnalysisController@index')->middleware(['auth','CheckSalesManagementRole','session.timeout'])->name('salesrevenue');
Route::post('/sales/revenueanalysis/filter', 'RevenueAnalysisController@analysisFilter')->middleware(['auth', 'short.cache','session.timeout'])->name('salesrevenuefilter');
Route::get('/sales/revenueanalysis/export', 'RevenueAnalysisController@analysisexport')->middleware(['auth','CheckSalesManagementRole','session.timeout'])->name('salesrevenueanalysisexport');
/* * ************************************************** Revenue details dashboard********************************************************************************************** */

/* * ************************************************** SME MEMBER LIST CREATION********************************************************************************************** */
Route::get('technical/memberlistuploadform', 'SmememberlistController@index')->middleware(['auth','technical','session.timeout'])->name('smelistform');
Route::post('technical/memberlistsave', 'SmememberlistController@generateExcelData')->middleware(['auth','technical','session.timeout'])->name('smememberlistupload');
Route::post('technical/generateexcel', 'SmememberlistController@createExcel')->middleware(['auth','technical','session.timeout'])->name('createexcel');
Route::get('technical/downloadsamplememberlist/{memberlist}/{filename?}', 'SmememberlistController@downloadSamplememberlisttemplate')->middleware(['auth','technical','session.timeout'])->name('downloadsamplememberlist');


/* * ************************************************** SME MEMBER LIST CREATION END********************************************************************************************** */
Route::get('quality/customer/surveyreport', 'Client\ClientController@getSurveyreportform')->middleware(['auth','session.timeout'])->name('customersurveyreportform');
Route::post('quality/customer/surveyreportfilter', 'Client\ClientController@getSurveydetails')->middleware(['auth','session.timeout'])->name('customersurveysendfilter');
Route::get('quality/customer/surveyreportexport', 'Client\ClientController@exportSurveydetails')->middleware(['auth','session.timeout'])->name('surveydetailsexport');

/* * ************************************************** POLICY PRORATE START********************************************************************************************** */
Route::post('policy/prorate/setting/{policyId}', 'proratesettingController@index')->middleware(['auth','session.timeout'])->name('proratesetting');
Route::post('policy/prorate/save/setting', 'proratesettingController@saveinitialdata')->middleware(['auth','session.timeout'])->name('saveprorateinitialsetting');

Route::post('policy/prorata/edit', 'proratesettingController@editprodata')->middleware(['auth','session.timeout'])->name('editprorata');
Route::post('policy/prorata/remove', 'proratesettingController@removeprorata')->middleware(['auth','session.timeout'])->name('removeprorata');

Route::post('policy/prorata/savenewclass', 'proratesettingController@savenewclassdata')->middleware(['auth','session.timeout'])->name('saveproratenewclass');





/* * ************************************************** POLICY PRORATE END********************************************************************************************** */
Route::post('policy/endorsementrequest/assign/{endcrmId}/supervisor', 'Policy\PolicyController@assignendorsementSupervisor')->middleware(['auth','session.timeout'])->name('assignendorsementsupervisor');

Route::get('selfhandled/customers', 'Customer\CustomerController@gethandlecustomer')->middleware(['auth','session.timeout'])->name('selfhandledcustomer');

Route::get('selfhandled/getselfhandledcustomers', 'Customer\CustomerController@getSelfhandlecustomerData')->middleware(['auth', 'short.cache','session.timeout'])->name('getselfhandledcustomers');

/* * ************************************************** CUSTOMER MANAGEMENT USER RELATED********************************************************************************************** */
Route::post('customer/managementusers/edit', 'Customer\CustomerController@editCustomermanagemetusers')->middleware(['auth','session.timeout'])->name('updatecustomermanagemetusers');

/* * ************************************************** OPERATION REQUEST COUNT CLICK FILTER********************************************************************************************** */
Route::get('operationrequeststatuscount/{status}/filter/{userid}', 'Dashboard\DashboardController@operationrequeststatuscountfilter')->middleware(['auth', 'short.cache','session.timeout'])->name('operationrequeststatuscountfilter');
Route::get('operation/user/{userid}/handlingcustomers', 'Dashboard\DashboardController@operationuserhandlecustomers')->middleware(['auth', 'short.cache','session.timeout'])->name('operationuserhandlecustomers');
/* * ************************************************** OPERATION PUBLIC DASHBOARD********************************************************************************************** */
Route::get('operation/request/dashboard', 'Publicdashboard\PublicdashboardController@operationpendingrequestdetails')->name('pendingrequestcount');

/* * ************************************************** OPERATION PUBLIC DASHBOARD********************************************************************************************** */
Route::post('complaint/{complaintid}/updatestatus', 'Complaint\ComplaintController@updateComplaintStatus')->middleware(['auth','session.timeout'])->name('updatecomplaintstatus');
Route::post('complaint/{complaintid}/saveclosedstatus', 'Complaint\ComplaintController@complaintcloseStatus')->middleware(['auth','session.timeout'])->name('saveclosedstatus');
Route::post('complaint/{complaintid}/savecomment', 'Complaint\ComplaintController@addComplaintcomments')->middleware(['auth','session.timeout'])->name('savecomplaintcomments');
Route::post('claim/{claimid}/savecomment', 'Claim\ClaimController@addClaimcomments')->middleware(['auth','session.timeout'])->name('saveclaimcomments');

/******************************************************************************* SLA Report operation **********************************************************************************************************************************************************/
Route::post('reports/operation/endorsementrequestsla', 'Report\OperationReportController@endorsementrequestSlaReport')->middleware(['auth','session.timeout'])->name('endorsementrequestsla');
Route::get('reports/operation/endorsementrequestslaform', 'Report\OperationReportController@endorsementrequestSlafilter')->middleware(['auth','session.timeout'])->name('endorsementrequestslafilter');
/******************************************************************************* Comment delete area **********************************************************************************************************************************************************/
Route::delete('/comment/{id}', 'Comments\CommentController@delete')->middleware(['auth', 'short.cache','session.timeout'])->name('comment.delete');
Route::delete('/crmcomment/{id}', 'Comments\CommentController@crmcommentdelete')->middleware(['auth', 'short.cache','session.timeout'])->name('crmcomment.delete');

/******************************************************************************* Login otp **********************************************************************************************************************************************************/
Route::get('/otp', 'UserController@showOtpForm')->name('otp.form');
Route::post('/otp', 'UserController@verifyOtp')->name('otp.verify');
Route::post('/otp/resend', 'UserController@resendOtp')->name('otp.resend');

/******************************************************************************* Forgot passwod **********************************************************************************************************************************************************/
Route::get('verify-otp', 'UserController@showforgotpasswordOtpForm')->name('forgot.otp.form');
Route::post('verify-otp', 'UserController@verifyforgotpasswordOtp')->name('forgot.verifyOtp');
Route::get('reset-password', 'UserController@showResetForm')->name('forgot.reset.form');
Route::post('reset-password', 'UserController@resetPassword')->name('forgot.reset');

/******************************************************************************* Customer user actions **********************************************************************************************************************************************************/
Route::post('/user/{id}/deactivate', 'UserController@deactivate');
Route::post('/user/{id}/activate', 'UserController@activate');

/******************************************************************************* Customer email add actions **********************************************************************************************************************************************************/
Route::post('/customer/{id}/email/add', 'Customer\CustomerController@addcustomeremails')->name('customer.emailadd');
Route::post('/customer/{id}/email/update', 'Customer\CustomerController@updatecustomeremails')->name('customer.emailupdate');
Route::post('/customer/email/delete/{id}', 'Customer\CustomerController@deleteCustomerEmail') ->name('customer.emaildelete');


