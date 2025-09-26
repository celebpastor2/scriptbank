let isRestocker 	= document.querySelector("input[value='restocker']");
let isManufacturer 	= document.querySelector("input[value='manufacturer']");
let purchaseValue 	= document.getElementById('_item_product_value');//
let noteAddress 	= document.getElementById('_merchants_note_address');//
let emailAddress 	= document.getElementById('_merchants_email_address');
let phoneNumber 	= document.getElementById('_merchants_phone_number');
let bizRegion 		= document.getElementById('_merchants_business_region');
let bizCountry 		= document.getElementById('_merchants_business_country');
let saveBtn		 	= document.getElementById('save_item_button');//

//selecting the divs.
let addressP 		= document.querySelector("._merchants_note_address_field");
let emailP			= document.querySelector("._merchants_email_address_field");
let phoneP			= document.querySelector("._merchants_phone_number_field");
let regionP			= document.querySelector("._merchants_business_region_field");
let countryP		= document.querySelector("._merchants_business_country_field");

if(  addressP )
	addressP.style.display = "none";

if( emailP )
	emailP.style.display = "none";

if( phoneP )
	phoneP.style.display = "none";

if( regionP )
	regionP.style.display = "none";

if( countryP )
	countryP.style.display = "none";

delete localStorage.isRestocker;
delete localStorage.isRestockerSet;
delete localStorage.manufacturer;

function checkIsRestocker(el){
	console.log( "this" + this );
	if( el.checked && el.value == 'restocker'){
		addressP.style.display 		= 'block';
		emailP.style.display 		= 'block';
		phoneP.style.display 		= 'block';
		regionP.style.display 		= 'block';
		countryP.style.display 		= 'block';
		noteAddress.style.display 	= 'block';
		emailAddress.style.display 	= 'block';
		phoneNumber.style.display 	= 'block';
		bizRegion.style.display 	= 'block';
		bizCountry.style.display 	= 'block';
		saveBtn.style.display 		= 'block';
		localStorage.isRestocker = "TRUE";
	}
	else if( ! el.checked && el.value == 'restocker' && addressP.style.display != 'none' ){
		addressP.style.display = 'none';
		emailP.style.display	= 'none';
	}
	else if( el.checked && el.value == 'manufacturer' ){
		addressP.style.display = 'none';
		emailP.style.display	= 'none';
		localStorage.manufacturer = 'TRUE';
		
		let html = addressP.innerHTML;
		addressp.innerHTML = '<p>Please use the form below to add items to your store budget. Your items added will be all investment that need to be made to create this product.</p>';
		addressP.style.display = 'block';
		
		setTimeout(function(){
			addressP.style.display = 'none';
			addressP.innerHTML = html;  
		}, 5000);
	}
}

if( isRestocker ){
	isRestocker.onclick = function(){ checkIsRestocker(isRestocker) };
}

if( isManufacturer ){
	isManufacturer.onclick = function(){ checkIsRestocker(isManufacturer) };
}

if( saveBtn ){
	saveBtn.onclick = function(){
		if( purchaseValue && purchaseValue.value != "" )
			localStorage.purchaseValue = purchaseValue.value;
		
		if( emailAddress && emailAddress.value != "" )
			localStorage.merchantEmail = emailAddress.value;
		
		if( phoneNumber && phoneNumber.value != "" )
			localStorage.merchantPhone = phoneNumber.value;
		
		if( bizRegion && bizRegion.value != "" )
			localStorage.merchantRegion = bizRegion.value;
		
		if( bizCountry && bizCountry.value != "" )
			localStorage.merchantCountry = bizCountry.value;
		
		if( noteAddress && noteAddress.value != "" )
			localStorage.merchantNote = noteAddress.value;
		
		else if( noteAddress ){
			let conf = confirm('Do You Want to Create a new Note for this Merchant? This May be Required if The Merchant is not in the Scriptbill Network. When Your Budget executes, this note will be funded, the merchant can then be contacted by you with this note to make withdrawal of the funds or you can do it on behalf of the merchant, by withdrawing directly to the merchants bank account for payment. Your investor or CMBF Business Manager may need to confirm this transaction.');
			
			if( conf ){
				//Scriptbill.createNewScriptbillWallet()
			}
			
		}
	}
}

if( purchaseValue ){
	purchaseValue.oninput = function(){  
		localStorage.purchaseValue = this.value;
	}
}
if( noteAddress ){
	noteAddress.oninput = function(){  
		localStorage.merchantNote = this.value;
	}
}
if( emailAddress ){
	emailAddress.oninput = function(){  
		localStorage.merchantEmail = this.value;
	}
}






