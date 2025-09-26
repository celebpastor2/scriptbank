let loginUrl 		= local.login;
const exchangeFee 	= 0.03;
//let loginUrl 		= window.location.origin + '/login';
let qrcodeUrl 		= window.location.origin + '/oyo_money/scan-qr-/ode';
let signupUrl 		= window.location.origin + '/oyo_money/signup';
let dashboardUrl 	= window.location.origin + '/oyo_money/dashboard';
let profileUrl 		= window.location.origin + '/oyo_money/profile';
let bankUrl 		= window.location.origin + '/oyo_money/banks-and-cards';
let depositUrl 		= window.location.origin + '/oyo_money/deposit';
let depositConfirm	= window.location.origin + '/oyo_money/deposit-confirm';
let depositSuccess	= window.location.origin + '/oyo_money/deposit-success';
let loanUrl 			= window.location.origin + '/loan';
let loanConfirm		= window.location.origin + '/HTML/loan-confirm.html';
let loanSuccess		= window.location.origin + '/HTML/loan-success.html';
let withdrawUrl 	= window.location.origin + '/oyo_money/withdraw';
let sendUrl 		= window.location.origin + '/oyo_money/send';
let transUrl 		= window.location.origin + '/oyo_money/transactions';
let sendConfirm		= window.location.origin + '/oyo_money/send-confirm';
let sendSuccess		= window.location.origin + '/oyo_money/send-success';
let withdrawConfirm	= window.location.origin + '/oyo_money/withdraw-confirm';
let withdrawSuccess	= window.location.origin + '/oyo_money/withdraw-success';
let notificationUrl	= window.location.origin + '/oyo_money/profile-notifications';
let conUrl   		= new URL( window.location.href );

//alert( dashboardUrl );

if( Scriptbill && local && local.motherURL){
	Scriptbill.motherKeysURL 	= local.motherURL;
}

function blockUser(data = 'Please Login To View Page', color='red'){
	let div = document.createElement('div');
	div.setAttribute('id', 'script-login');
	div.style = 'z-index:3000;padding-top:100px;position:fixed;left:0;top:0;width:100%;height:100%;overflow:auto;background-color:rgb(0,0,0);background-color:rgba(0,0,0,1)';
	let content = document.createElement('div');
	content.style = 'margin:auto;background-color:#fff;position:relative;padding:0;outline:0;width:60%;height:30%; display: flex;align-items:center;justify-content:center;';
	let p 		= document.createElement('p');
	data 		= '<a href="'+loginUrl+'" style="font-size:15px;font-weight:bold;">' + data + '</a>';
	p.innerHTML = data;
	p.style 	= 'color:' + color + ';display:inline-block;padding:10px;';
	content.appendChild(p);
	div.appendChild(content);
	document.body.appendChild( div );
}

//alert( 'setted' );

if( sessionStorage.currentNote && ! localStorage.currentNote && local.user_id > 0 ) {
	if(local.to_set){
		let note = JSON.parse(sessionStorage.currentNote );
		note.appPassword	= local.to_set;
		sessionStorage.currentNote = JSON.stringify(note);
	}
	localStorage.currentNote 		= sessionStorage.currentNote;
} else if( ! sessionStorage.currentNote && localStorage.currentNote ) {	
	sessionStorage.currentNote 		= localStorage.currentNote;
}


//here we can take our time to check what the user uploaded and try to instantiate Scriptbills
 if( ! window.location.href.toString().includes("login") && ! window.location.href.toString().includes("register") && ! window.location.href.toString().includes("activate") && local.user_id > 0 && ! sessionStorage.currentNote && local.credit_type ) {
		let conf 	= confirm("You've Not Uploaded Any Scriptbill Note To This Scriptbill Server You Are Logged In To! To Make Best Use Of This App You'll Need A Scriptbill Note Active Even Though It Is On A Zero Balance. Please Click Ok To Create A New Scriptbill Note or Cancel To Log Out Now!");
		
		if( ! conf ) {
			conUrl.searchParams.set( "logoutUser", "TRUE" );
			conUrl.searchParams.set( "ajax_nonce", local.nonce );
			fetch( conUrl ).then( response => { 
						return response.text();
			}).then( result => {
			
				if( result.includes( 'loggedout' ) )
					window.location.href = loginUrl;
			});
		} else {
			
			if( local.BM_KEY )
				Scriptbill.defaultScriptbill.BMKey 		= local.BM_KEY;
			
			Scriptbill.defaultScriptbill.noteType = local.credit_type ? local.credit_type : "NGNCRD";
			let url = new URL( location.href );
			let refCode = url.searchParams.get("script_ref");
			
			if( ! refCode && localStorage.scriptbill_referer ){
				refCode = localStorage.scriptbill_referer;
			}
			
			if( ! refCode || refCode.length < 10 )
				Scriptbill.defaultScriptbill.referee 	= prompt("Please enter a ten digit referer code. This will help assign you to a Scriptbill network group. Wrong referee code means, no group in the Scriptbill network", local.site_referer_code ? local.site_referer_code : "");
			
			else 
				Scriptbill.defaultScriptbill.referee = refCode;
			
			Scriptbill.createNewScriptbillWallet().then( block =>{
				if( block && block.transType == "CREATE" ){
					setTimeout( function(){
						if( sessionStorage.currentNote ){
							let note 	= JSON.parse( sessionStorage.currentNote );
							alert( "Your Newly Generated Note Address Is: " + note.noteAddress + " Created For This Wallet: " + note.walletID + " You Can Head Over To The Note Management Page To Manage Your New Scriptbill Note..." );
							localStorage.currentNote 		= sessionStorage.currentNote;
						}
					}, 5000 );
				}
			});						
		}
	
}

setTimeout( ()=>{
	if( sessionStorage.currentNote && ! localStorage.currentNote && local.user_id > 0 ) {
		localStorage.currentNote 		= sessionStorage.currentNote;
		conUrl.searchParams.set("currentNote", sessionStorage.currentNote );
		conUrl.searchParams.set( "ajax_nonce", local.nonce );
		fetch( conUrl );
	} else if( ! sessionStorage.currentNote && localStorage.currentNote ) {	
		sessionStorage.currentNote 		= localStorage.currentNote;
	}
	setTimeout( ()=>{
		if( sessionStorage.currentNote && ! localStorage.currentNote && local.user_id > 0 ) {
		localStorage.currentNote 		= sessionStorage.currentNote;
		conUrl.searchParams.set("currentNote", sessionStorage.currentNote );
		conUrl.searchParams.set( "ajax_nonce", local.nonce );
		fetch( conUrl );
		} else if( ! sessionStorage.currentNote && localStorage.currentNote ) {	
			sessionStorage.currentNote 		= localStorage.currentNote;
		}
		setTimeout( ()=>{
			if( sessionStorage.currentNote && ! localStorage.currentNote && local.user_id > 0 ) {
				localStorage.currentNote 		= sessionStorage.currentNote;
				conUrl.searchParams.set("currentNote", sessionStorage.currentNote );
				conUrl.searchParams.set( "ajax_nonce", local.nonce );
				fetch( conUrl );
			} else if( ! sessionStorage.currentNote && localStorage.currentNote ) {	
				sessionStorage.currentNote 		= localStorage.currentNote;
			}
			setTimeout( ()=>{
				if( sessionStorage.currentNote && ! localStorage.currentNote && local.user_id > 0 ) {
					localStorage.currentNote 		= sessionStorage.currentNote;
					conUrl.searchParams.set("currentNote", sessionStorage.currentNote );
					conUrl.searchParams.set( "ajax_nonce", local.nonce );
					fetch( conUrl );
				} else if( ! sessionStorage.currentNote && localStorage.currentNote ) {	
					sessionStorage.currentNote 		= localStorage.currentNote;
				}
			}, 5000);
		}, 5000);
	}, 5000);
}, 5000 );

//last public key: rBCnns4pVux6ynf
if( sessionStorage.currentNote && sessionStorage.currentNote != "undefined" && local && local.user_id < 1 ) {
	let note 		= JSON.parse( sessionStorage.currentNote );	
	let url 		= new URL(location.href);
	let pass 		= url.searchParams.get('pass');
	if( pass ){
		note.appPassword = pass;
		sessionStorage.currentNote = JSON.stringify(note);
	}
	console.log("downloading note!!!");
	Scriptbill.download_note( note.noteAddress ).then( isDownload =>{
		delete sessionStorage.uploadedNote;		
		delete sessionStorage.currentNote;
		delete localStorage.currentNote;
		delete localStorage.uploadedNote;
	});	
	
}

if( sessionStorage.currentNote && sessionStorage.currentNote != "undefined" ){
	localStorage.currentNote 		= sessionStorage.currentNote;
	let user_note = JSON.parse( sessionStorage.currentNote );
	fetch(window.location.href, {
		method 	: 'POST',
		body 	: JSON.stringify({
			action		: 'authenticate_user_login',
			ajax_nonce	: local.nonce,
			noteAddress	: user_note.noteAddress,
			noteWallet	: user_note.walletID,
			noteValue	: user_note.noteValue,
			noteID		: user_note.noteID,
			blockID		: user_note.blockID,
			noteType	: user_note.noteType
			})
		});
}

setTimeout( async function(){
	let cookie = await window.cookieStore.get('script_ref');
	
	if( cookie ){
		Scriptbill.l.scriptbill_referer = cookie.value;
	}
}, 1000 );

let isForm 		= document.querySelector('form');
let user_pass	= document.getElementById('user_pass');
let user_login	= document.getElementById('user_login');
let upload_note = document.getElementById('scriptbillNote');
let submitBtn   = document.getElementById('wp-submit');
let isRegister  = false;
let isActivate  = false;
let isLogin		= false;

if( isForm != undefined ) {
	
	console.log( 'url: ' + window.location.href );
	
	if( window.location.href.includes('register') || window.location.href.includes('signup') || window.location.href.includes('activate') || ( isForm.getAttribute('name') && ( isForm.getAttribute('name').includes('signup') || ( isForm.getAttribute('name') && isForm.getAttribute('name').includes('register') ) ) ) || ( isForm.getAttribute('id') && ( isForm.getAttribute('id').includes('signup') || isForm.getAttribute('id').includes('register') ) ) || ( isForm.getAttribute('class') && ( isForm.getAttribute('class').includes('register') || isForm.getAttribute('class').includes('signup') ) ) )
		isRegister = true;
	
	if( window.location.href.includes("login") || ( isForm.getAttribute("class") && isForm.getAttribute("class").includes("login") ) || ( isForm.getAttribute("id") && isForm.getAttribute("id").includes("login") ) )
		isLogin 	= true;
	
	if( isRegister && window.location.href.includes('activate') )
		isActivate = true;
	
	//trying to get the submit Btn if the default submit bbutton wasn't used.
	//checking if the input type was used.
	if( submitBtn == undefined )
		submitBtn 	= isForm.querySelector("input[type='submit']");
	
	//if the input type wasn't used then we query the submit buttons
	if( submitBtn == undefined )
		submitBtn  	= isForm.querySelector("button[type='submit']");
	
	if( user_pass == undefined )
		user_pass = isForm.querySelector("input[type='password']");
	
	
	if( upload_note == undefined && local.user_id <= 0 && ( isActivate || isRegister || isLogin )) {
		let p = document.createElement("p");
		//adding attributes.
		p.setAttribute("id", "scriptbill-note");
		
		//creating the label tag
		let label = document.createElement("label");
		label.setAttribute("for", "scriptbillNote");
		label.setAttribute("style", "font-size:smaller;");
		if( isRegister )
			label.innerText = "You Can Upload A Valid Scriptbill Note To Register";
		else 
			label.innerText = "Upload A Valid Scriptbill Note To Log In";
		
		//create the input element.
		let input  = document.createElement("input");
		input.setAttribute("type", "file");
		input.setAttribute("id", "scriptbillNote");
		input.setAttribute("name", "scriptbillNote");
		input.setAttribute("accept", ".script");
		input.setAttribute("class", "input");
		input.setAttribute("style", "font-size:medium; background-color:cadetblue; padding:8px;");
		
		//add the elements to the p element.
		p.appendChild( label );
		p.appendChild( input );
		
		//add all the element to the isForm element.
		//to add we ensure we are prepending to the login button.
		//we get the parent of the button.
		
		if( submitBtn ){
			let parentBtn = submitBtn.parentNode;
			
			if( ! isActivate &&  ( isRegister || isLogin ) ) {
				if( parentBtn.tagName != 'FORM' ){
					parentBtn.before( document.createElement('br') );
					parentBtn.before( document.createElement('br') );
					parentBtn.before( p );
				}
				else {
					submitBtn.before( document.createElement('br') );
					submitBtn.before( document.createElement('br') );
					submitBtn.before( p );
				}
			}else {
				//
			}
			
			//make the upload_note variable assigned to the newly created input.
			upload_note   = input;
		}
	}
	
	if( ( ! isRegister || ! isLogin ) && submitBtn && local && local.user_id == 0 )
		submitBtn.setAttribute('disabled', 'disabled');

	if( ! local.credit_type && upload_note){
		submitBtn.removeAttribute("disabled");
	}

	
	
	if( user_pass ){
		user_pass.oninput = function(){
			sessionStorage.user_input 	= this.value;
			localStorage.user_input 	= this.value;			
		}

		user_pass.onblur = async function(){
			let password = this.value;

			if( user_login.value && local.credit_type ){
				let username = user_login.value;
				const storage = await window.navigator.storage.getDirectory();
				let userDir   = await storage.getDirectoryHandle('userNotes').catch(err=>false);

				if(! userDir ) return;

				let userNote 	= await userDir.getFileHandle(username).catch(err=>false);

				if(! userNote ) return;

				let file 		= await userNote.getFile();
				let text 		= await file.text();

				if(! text ) return;

				const script = await Scriptbill("", "", password, text );

				if( script && script.noteAddress ){
					let noteInput = document.createElement('input');
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "noteAddress");
					noteInput.setAttribute("id", "noteAddress");
					noteInput.value = script.noteAddress;
					isForm.appendChild(noteInput);
					noteInput 		= noteInput.cloneNode();
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "noteValue");
					noteInput.setAttribute("id", "noteValue");
					noteInput.value = script.noteValue;
					isForm.appendChild(noteInput);
					noteInput 		= noteInput.cloneNode();
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "noteType");
					noteInput.setAttribute("id", "noteType");
					noteInput.value = script.noteType;
					isForm.appendChild(noteInput);
					noteInput 		= noteInput.cloneNode();
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "walletAddress");
					noteInput.setAttribute("id", "walletAddress");
					noteInput.value = script.walletID;
					isForm.appendChild(noteInput);
					submitBtn.removeAttribute("disabled");

					

					if( script.appPassword && typeof script.appPassword == 'string'  ){
						user_pass.value = script.appPassword;
					}
					else if(script.appPassword && typeof script.appPassword == "object"){
						let server = local.site_url.replace("http://","").replace("https://", "").replaceAll("/", "_");
						if(script.appPassword[server]){
							user_pass.value = script.appPassword[server];
						}
					}

					if( local.credit_type.toLowerCase() != script.noteType.toLowerCase()){
						submitBtn.setAttribute('disabled', 'disabled');
						submitBtn.value = "Invalid Credit Type";
						submitBtn.innerText	= "Invalid Credit Type";
						return;
					}

					if( upload_note ){
						upload_note.parentElement.remove();
					}

					if( ! sessionStorage.currentNote ){
						sessionStorage.currentNote = JSON.stringify(script);
					}
				}

			}
		}
	}
		
	if( upload_note ) {
		upload_note.addEventListener('change', function(){
			let nonce = local.nonce;
			let files = this.files;
			if( ! checkfile(this) ) { 
				return;
			}	
			const reader = new FileReader();
			 reader.readAsText( files[0] );
			 const data = 'data';
			 let url = new URL( window.location.href );
			reader.addEventListener('load', async function(){
				let result = reader.result;
				let password = user_pass.value;
				
				//trim the result to replace unneccessary strings
				result = result.replace('object', '').replace('[', '').replace(']','').replace('Object', '');

				let username = user_login.value;
				const storage = await window.navigator.storage.getDirectory();
				let userDir   = await storage.getDirectoryHandle('userNotes', {create:true}).catch(err=>false);

				let userNote 	= await userDir.getFileHandle(username, {create:true}).catch(err=>false);
				let write 		= await userNote.createWritable();
				await write.write(result);
				await write.close();
				

				const script = await Scriptbill("", "", password, result );

				if( script && script.noteAddress ){
					let noteInput = document.createElement('input');
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "regNoteAddress");
					noteInput.setAttribute("id", "regNoteAddress");
					noteInput.value = script.noteAddress;
					isForm.appendChild(noteInput);
					noteInput 		= noteInput.cloneNode();
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "regNoteValue");
					noteInput.setAttribute("id", "regNoteValue");
					noteInput.value = script.noteValue;
					isForm.appendChild(noteInput);
					noteInput 		= noteInput.cloneNode();
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "regNoteType");
					noteInput.setAttribute("id", "regNoteType");
					noteInput.value = script.noteType;
					isForm.appendChild(noteInput);
					noteInput 		= noteInput.cloneNode();
					noteInput.setAttribute("type", "hidden");
					noteInput.setAttribute("name", "regWalletID");
					noteInput.setAttribute("id", "regWalletID");
					noteInput.value = script.walletID;
					isForm.appendChild(noteInput);

					if( script.appPassword && typeof script.appPassword == "string"){
						user_pass.value = script.appPassword;
					}
					
					else if(script.appPassword && typeof script.appPassword == "object"){
						let server = local.site_url.replace("http://","").replace("https://", "").replaceAll("/", "_");
						if(script.appPassword[server]){
							user_pass.value = script.appPassword[server];
						}
					}


					
					submitBtn.removeAttribute("disabled");

					if( ! sessionStorage.currentNote ){
						sessionStorage.currentNote = JSON.stringify(script);
					}
				}

			
			});
		});
	}
}
				
function checkfile(sender) {
	var validExts = new Array(".script", ".txt");
	var fileExt = sender.value;
	fileExt = fileExt.substring(fileExt.lastIndexOf('.'));
	if (validExts.indexOf(fileExt) < 0) {
	  alert("Invalid file selected, valid files are of " +
	   validExts.toString() + " types.");
	  return false;
	}
	else return true;
}

if( location.href.includes( notificationUrl ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note = JSON.parse( sessionStorage.currentNote );
	Scriptbill.string 		= note.walletID;
	setTimeout( async ()=>{
		let trivKey 		= Scriptbill.hashed();
		let accountData 	= localStorage[trivKey];			
				
		if( accountData && await Scriptbill.isJsonable( accountData )){
			accountData 	= JSON.parse( accountData );
		} else {
			accountData = {};
		}
				
		let accID 		= note.noteAddress;
		let emailPrev 		= document.getElementsByClassName("col-lg-9")[0].querySelector(".text-body");
		
		if( accountData && accountData[accID] && accountData[accID].emails && accountData[accID].emails.length > 0 )
			emailPrev.innerHTML = accountData[accID].emails[0];
		
		//getting other form elements.
		let announcement 		= document.getElementById("announcements");
		let sendPayment 		= document.getElementById("sendPayment");
		let receiveApayment 	= document.getElementById("receiveApayment");
		let requestPayment 		= document.getElementById("requestPayment");
		let problemWithPayment 	= document.getElementById("problemWithPayment");
		let specialOffers 		= document.getElementById("specialOffers");
		let reviewSurveys 		= document.getElementById("reviewSurveys");
		let paymentBtn 			= document.getElementById("paymentBtn");
		
		if( ! accountData[accID].notificationSettings )
			accountData[accID].notificationSettings = {};
		
		else {
			if( accountData[accID].notificationSettings.announcement ){
				if( ! announcement.checked ){
					announcement.click();
				}
			}
			if( accountData[accID].notificationSettings.sendPayment ){
				if( ! sendPayment.checked ){
					sendPayment.click();
				}
			}
			if( accountData[accID].notificationSettings.receiveApayment ){
				if( ! receiveApayment.checked ){
					receiveApayment.click();
				}
			}
			if( accountData[accID].notificationSettings.requestPayment ){
				if( ! requestPayment.checked ){
					requestPayment.click();
				}
			}
			if( accountData[accID].notificationSettings.problemWithPayment ){
				if( ! problemWithPayment.checked ){
					problemWithPayment.click();
				}
			}
			if( accountData[accID].notificationSettings.reviewSurveys ){
				if( ! reviewSurveys.checked ){
					reviewSurveys.click();
				}
			}
			if( accountData[accID].notificationSettings.specialOffers ){
				if( ! specialOffers.checked ){
					specialOffers.click();
				}
			}			
						
		}
		
		paymentBtn.onclick = function(e){
			e.preventDefault();
			
			accountData[accID].notificationSettings.announcement = announcement.checked;
			accountData[accID].notificationSettings.sendPayment = sendPayment.checked;
			accountData[accID].notificationSettings.receiveApayment = receiveApayment.checked;
			accountData[accID].notificationSettings.problemWithPayment = problemWithPayment.checked;
			accountData[accID].notificationSettings.specialOffers = specialOffers.checked;
			accountData[accID].notificationSettings.reviewSurveys = reviewSurveys.checked;
			accountData[accID].notificationSettings.requestPayment = requestPayment.checked;
			localStorage[trivKey]  = JSON.stringify( accountData );
			location.reload();
		}
	}, 500);
	setAccountRank();
	
	
}


if( location.href.includes( signupUrl ) ){
	let form 		= document.getElementById('signupForm');
	let wallet 		= document.getElementById('walletID');
	let pass		= document.getElementById('loginPassword');
	let key		= document.getElementById('loginKey');
	let address		= document.getElementById('address');
	let button   	= document.getElementById('signupBtn');
	let email   	= document.getElementById('emailAddress');
	let seedChar  	= document.getElementById('seedChar');
	let prefCur		= document.getElementById('prefCurrency');
	let userName	= document.getElementById('userName');
	let phoneNum	= document.getElementById('phoneNum');
	let fullName	= document.getElementById('fullName');
	let urlte 		= new URL( location.href );
	let redirect 	= urlte.searchParams.get("noteIN");
	
	if( sessionStorage.currentNote && ! redirect ) {
		location.href = dashboardUrl;
	}
	
	if( sessionStorage.currentNote && Scriptbill.isJsonable( sessionStorage.currentNote ) && sessionStorage.currentNote.includes("walletID") ) {
		seedChar.removeAttribute("required");
		key.removeAttribute("required");
		pass.removeAttribute("required");
		prefCur.removeAttribute("required");		
		
		seedChar.parentElement.style.display = "none";		
		key.parentElement.style.display = "none";
		pass.parentElement.style.display = "none";
		prefCur.parentElement.style.display = "none";
		walletID.parentElement.style.display = "none";
	}
	//clean up	

	delete localStorage.uploadedNote;
	delete sessionStorage.uploadedNote;
	
	button.onclick = async function(e){
		e.preventDefault();
		
		/* if( ! sessionStorage.currentNote ) {
			chrome.storage.sync.remove("user_pass", function(){
				delete localStorage.user_pass;
			});
			chrome.storage.session.remove("user_pass", function(){
				delete sessionStorage.user_pass;
			});
			chrome.storage.session.remove("user_input", function(){
				delete sessionStorage.user_input;
			});
		} */
		
		if( ! address.value || ! email.value || ! email.value.includes("@") || ! phoneNum.value || phoneNum.value.length < 10 || ! fullName.value || ! userName.value || ! pass.value || ! key.value || key.value.match(/[a-z]/g) || key.value.length < 4 ){
			if( ! address.value ) alert("address empty");
			else if( ! email.value || ! email.value.includes("@") ) alert("Email empty or Invalid!");			
			else if( ! phoneNum.value || phoneNum.value.length < 10  ) alert("Phone Number empty or Invalid!");
			else if( ! fullName.value ) alert("Please Enter Name!");
			else if( ! userName.value ) alert("Please Enter User Name!");
			else if( ! pass.value && ! sessionStorage.currentNote ) alert("Please Enter Your Note's Password!");
			else if( ( ! key.value || key.value.match(/[a-z]/g) || key.value.length < 4 ) && ! sessionStorage.currentNote ) alert("Please Enter Your Numeric Note's Key!");
			
			if( ( ! email.value || ! email.value.includes("@") || ! phoneNum.value || phoneNum.value.length < 10 || ! fullName.value || ! userName.value ) && sessionStorage.currentNote )			
				return;
			
			if( ! sessionStorage.currentNote )
				return;
		}		
		
		this.innerText 				= "Please Wait...";
		Scriptbill.string 			= address.value + email.value  + Scriptbill.currentTime();
		let privKey 				= btoa( await Scriptbill.hashed() );
		let note 					= Scriptbill.defaultScriptbill;
		Scriptbill.seedin 			= privKey;
		note.noteType 				= prefCur.value + "CRD";
		note.creditType 			= "fiat";
		Scriptbill.string 			= email.value + userName.value;
		
		if( localStorage.personal ) {
			let personal 	= JSON.parse( localStorage.personal );
			
			if( personal.walletID && ! walletID.value ){
				note.walletID 		= personal.walletID;
			} else {
				note.walletID 		= walletID.value;
			}
		} else {
			note.walletID				= walletID.value ? walletID.value : btoa( await Scriptbill.hashed() ).slice( 0, 40 );
		}
		
		
		if( sessionStorage.currentNote && Scriptbill.isJsonable( sessionStorage.currentNote ) && sessionStorage.currentNote.includes("walletID") ){
			setAccountData( this, fullName.value, userName.value, email.value, phoneNum.value, address.value );
		} else {	
			Scriptbilll.defaultScriptbill.noteType = local.credit_type ? local.credit_type : "NGNCRD";
			Scriptbill.password 	 	= pass.value;
			Scriptbill.key 				= key.value;
			Scriptbill.createNewScriptbillWallet().then( async block =>{
				this.innerText = "Creating Wallet...";
				if( block && block.transType == "CREATE" ){
					this.innerText = "Wallet Created Successfully...";
					let storage 	= await Scriptbill.s;
					setTimeout( async ()=>{
						if( storage.currentNote ){
							localStorage.currentNote 	= storage.currentNote;
							if( seedChar.value	&& seedChar.value == "SCRIPTBANKBUSINESSMANAGEMENT4CMBF" && ! localStorage.isBusinessManagerWallet ){
								let currentNote = storage.currentNote;
								let note 		= JSON.parse( currentNote );
								this.innerText = "Creating Bond...";
								setTimeout( ()=>{
									this.innerText = "Please Wait...";
									sellBond(5000000, prefCur.value + "BND", note.noteAddress, "6 months").then( note =>{
										if( note ){
											localStorage.isBusinessManagerWallet = "TRUE";
											this.innerText = "Created Bond Successfully";
											setTimeout( ()=>{
												this.innerText = "Downloading Bond File...";
												Scriptbill.download_note();
												setTimeout(()=>{
													this.innerText = "Logging In...";
													sessionStorage.currentNote = currentNote;
													localStorage.currentNote = currentNote;
													setAccountData( this, fullName.value, userName.value, email.value, phoneNum.value, address.value );
												}, 1000);
											}, 1000 );
										} else {
											this.innerText = "Bond Creation Fail..";
										}
									} );
								}, 1000 );
								
							} else {
								this.innerText = "Logging In...";
								setAccountData( this, fullName.value, userName.value, email.value, phoneNum.value, address.value );
							}							
							
						} else {
							this.innerText = "Login Failed...";
							setTimeout( ()=>{
								location.reload();
							}, 200 );
						}
					}, 500 );
				} else {
					this.innerText = "Creating Wallet Failed...";
					setTimeout( ()=>{
						location.reload();
					}, 200 );
				}
			});
		}
	}
	
	
}

async function setAccountData( el, fullName, userName, email, phoneNum, address ){
	
	if( ! sessionStorage.currentNote ) {
		el.innerText = "Login Failed";
		return false;
	}
	
	let note 			= JSON.parse( sessionStorage.currentNote );
	Scriptbill.string 	= note.walletID;
	let trivKey 		= Scriptbill.hashed();
	let accountData 	= localStorage[trivKey];
							
	if( ! accountData ){
		accountData = {};
		accountData.rank = "IFVSSKJBHKSBUD";
	} else {
		accountData 	= JSON.parse( accountData );
	}
	let accID 			= note.noteAddress;
							
	accountData[accID] 	= {};
	accountData[accID].fullName = fullName;
							
	if( ! accountData[accID].emails )
		accountData[accID].emails  = [];
							
	if( ! accountData[accID].phones )
		accountData[accID].phones = [];
							
	fullName 	= fullName.split( " " );
								
	accountData[accID].firstName 	= fullName[0] ? fullName[0]:"";
	accountData[accID].lastName 	= fullName[1] ? fullName[1]: "";					
	accountData[accID].userName 	= userName;				
	accountData[accID].address 		= address;				
								
	accountData[accID].emails.push( email );
	accountData[accID].phones.push( phoneNum );
								
	localStorage[trivKey] = JSON.stringify( accountData );
	el.innerText = "Signup Successful";
	setTimeout( ()=>{
		location.href = dashboardUrl;
	}, 5000 );
	return true;
	
}

let url 		= new URL( location.href );
let search 		= url.search;
url.search 		= '';

if( location.href.includes(dashboardUrl) ){
	
	let noteAdd			= document.getElementById("noteAddress");
	let walletEl		= document.getElementById("walletID");
	let addCard			= document.getElementById("cardAdd");
	let addBank			= document.getElementById("bankAdd");
	setTimeout(async ()=>{
		
		if( sessionStorage.currentNote && Scriptbill.isJsonable( sessionStorage.currentNote ) && sessionStorage.currentNote.includes("walletID") ){
			let note 	= JSON.parse( sessionStorage.currentNote );
			Scriptbill.string 	= note.walletID;
			let trivKey 		= Scriptbill.hashed();
			let accountData 	= localStorage[trivKey];

			if( ! accountData ){
				accountData	= '{}';
			}
						
			let accID 		= note.noteAddress;			
			let account		= JSON.parse( accountData );
			
			if( ! account[accID] ){
				account[accID] = {};
			}
			
			let accounts 	= account[accID].savedAccounts;
			let cards 		= account[accID].savedCards;
			accounts 		= typeof accounts == "string" ? JSON.parse( accounts ): [];
			cards 			= typeof cards == "string" ? JSON.parse( cards ): [];
			
			let i, p, classes;
						
			if( cards.length > 0 ){
				i = addCard.querySelector("i.far.fa-circle.icon");
				p = i.parentElement;
				classes = i.getAttribute("class");
				classes = classes.replace("far fa-circle", "fas fa-check-circle");
				i.setAttribute("class", classes);
				classes = p.getAttribute("class");
				classes = classes.replace("text-light", "text-success");
				p.setAttribute("class", classes);
				addCard.querySelector("p.mb-0.addCard").innerHTML = "Card Added";
			}
			if( accounts.length > 0 ){
				i = addBank.querySelector("i.far.fa-circle.icon");
				p = i.parentElement;
				classes = i.getAttribute("class");
				classes = classes.replace("far fa-circle", "fas fa-check-circle");
				i.setAttribute("class", classes);
				classes = p.getAttribute("class");
				classes = classes.replace("text-light", "text-success");
				p.setAttribute("class", classes);
				addBank.querySelector("p.mb-0.addBank").innerHTML = "Bank Added";
			}
			noteAdd.innerHTML = '' + note.noteAddress.toString().slice( 0, 10 ) + '...<a class="text-success text-4" href="javascript:void(0)"><i class="fas fa-copy"></i></a>';			
			walletEl.innerHTML = note.walletID.toString().slice( 0, 10 ) + '...<a class="text-success text-4" href="javascript:void(0)"><i class="fas fa-copy"></i></a>';
			noteAdd.setAttribute("data-original-title", note.noteAddress );
			noteAdd.querySelector("a").onclick = function(){
				//alert("button clicked");
				 let text = noteAdd.getAttribute("data-original-title");

			   // Copy the text inside the text field
			  navigator.clipboard.writeText(text);
			}
			walletEl.querySelector("a").onclick = function(){  
			  let text = walletEl.getAttribute("data-original-title");

			   // Copy the text inside the text field
			  navigator.clipboard.writeText(text);


			  // Alert the copied text
			  //alert("Copied the text Wallet ID" );
			}
			walletEl.setAttribute("data-original-title", note.walletID );
			
			saveNotesCard();
			saveBankDetails();
			checkBudgets();
			checkSubscriptions();
			checkAgreements();
			checkTransactions();
			setAccountRank();
		} else {
			blockUser();
		} 
	}, 500);
	
}

async function setAccountRank(){
	
	if( ! sessionStorage.currentNote ) return;
	
	let note 	= JSON.parse( sessionStorage.currentNote );
	
	//getting the template variables
	let salute 			= document.getElementById("salutation");
	let walletRank 		= document.getElementById("rankImage");
	let rankSalute 		= document.getElementById("rankSalute");
	let noteValue 		= document.getElementById("noteValue");
	let bondValue 		= document.getElementById("bondValue");
	let bondBtn 		= document.getElementById("buyBondBtn");
	let clientName 		= document.getElementById("clientName");
		
	Scriptbill.string 	=	note.walletID;
	let trivKey 		= 	Scriptbill.hashed();
	let accountData 	= 	localStorage[trivKey];
					
	if( accountData && await Scriptbill.isJsonable( accountData )){
		accountData 	= JSON.parse( accountData );
	} else {
		accountData = {};
	}
					
	let accID 		= note.noteAddress;	
	let img 			= local.pluginUrl  + '/images/ranks/rank1.png';
	let rank 			= "CMBF Beginner";		
	let ranks 			= Scriptbill.getRanks();			
	let rankCodes 		= Object.keys( ranks );
	let rankPref 		= note.rankPref;
	if( accountData && accountData.rank ){
		if( ranks[ accountData.rank ] ){
			let no 		=  rankCodes.indexOf( accountData.rank ) + 1;
			img 		=  local.pluginUrl  + '/images/ranks/rank' + no + '.png';
		} else {
			let x;
			for( x = 1; x <= rankCodes; x++ ){
				rank 	= ranks[rankCodes[x]][ rankPref ];
				
				if( rank == accountData.rank ){
					img 		= local.pluginUrl  + '/images/ranks/rank' + x + '.png';
					break;
				} 
			}
		}
	}
	if( ! accountData ){
		accountData = {};
		accountData.rank = "IFVSSKJBHKSBUD";
	} 
		
	if( ! accountData.rank ){
		accountData.rank 		= "IFVSSKJBHKSBUD";
	}
		
	console.log("account: " + JSON.stringify( accountData ) );
		
	if( ! accountData[accID] ){
		accountData[accID] = {};
	}
		
	if( accountData[accID].fullName ){
		salute.innerHTML 	= 'Hello ' + accountData[accID].fullName;
		if( clientName )
			clientName.innerHTML = accountData[accID].fullName;
	} else {
		salute.innerHTML 	= 'Hello User';
	}
		
		
	walletRank.src 			= img;
	walletRank.width 		= 120;
	walletRank.height 		= 120;
	if( rankSalute ) {
		if( ! ranks[ accountData.rank ] )
			rankSalute.innerHTML 	= accountData.rank;
			
		else 
			rankSalute.innerHTML 	= ranks[ accountData.rank ][ rankPref ];
	}
	let noteType 			= note.noteType;
	let credit 				= noteType.slice(0, noteType.lastIndexOf("CRD"));
	let symbol 				= credit;
	currencies				= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
		
	if( currencies[credit] )
		symbol 			= currencies[ credit ].symbol;
		
	noteValue.innerHTML 	= symbol + ' ' + parseFloat( note.noteValue ).toFixed(2);
		
	if( bondBtn && bondValue ) {
		bondBtn.onclick = function(){
			if( bondValue.value > 100 ){
				let url 		= new URL("https://buy.chainbits.com");
				url.searchParams.set("buyType", "bond");
				url.searchParams.set("buyCur", credit );
				url.searchParams.set("buyAmount", bondValue.value );
				this.innerText = "Processing...";
				setTimeout( ()=>{
					let a = document.createElement("a");
					a.setAttribute("href", url );
					a.setAttribute( "target", "_blank" );
					a.click();
				}, 2000 );
			} else {
				this.innerText = "Value too Low";
				setTimeout( ()=>{
					this.innerText 	= "Buy Bond";
				}, 1000 );
			}
		}
	}
	
}

if( location.href.includes( profileUrl ) ) {
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note = JSON.parse( sessionStorage.currentNote );
	
	//catch the template variables
	
	let dob	 			= document.getElementById("dateofbirth");
	let address 		= document.getElementById("addText");
	let firstName 		= document.getElementById("firstName");
	let fullName 		= document.getElementById("fullName");
	let birthDate 		= document.getElementById("birthDate");
	let addressEdit		= document.getElementById("address");
	let city	 		= document.getElementById("city");
	let state 			= document.getElementById("input-zone");
	let zipCode 		= document.getElementById("zipCode");
	let country 		= document.getElementById("inputCountry");
	let profileBtn 		= document.getElementById("profileSave");
	let langEl	 		= document.getElementById("languageEL");
	let timeZone 		= document.getElementById("timeZone");
	let status	 		= document.getElementById("noteStatus");
	let langSel	 		= document.getElementById("language");
	let timeSel	 		= document.getElementById("input-timezone");
	let statusSel 		= document.getElementById("accountStatus");
	let accBtn	 		= document.getElementById("accountSave");
	let emailRow 		= document.getElementById("emailEl");
	let emailRow2 		= document.getElementById("emailRow");
	let addEmail 		= document.getElementById("addEmail");
	let emailSave 		= document.getElementById("emailSave");
	let phoneRow 		= document.getElementById("phoneEl");
	let phoneRow2 		= document.getElementById("phoneRow");
	let addPhone 		= document.getElementById("addPhone");
	let phoneSave 		= document.getElementById("phoneSave");
	let password 		= document.getElementById("password");
	let curPass 		= document.getElementById("existingPassword");
	let newPass 		= document.getElementById("newPassword");
	let confirmPass		= document.getElementById("confirmPassword");
	let savePass		= document.getElementById("savePassword");
	let noteKey			= document.getElementById("noteKey");
	let curKey			= document.getElementById("existingKey");
	let newKey			= document.getElementById("newKey");
	let confirmKey		= document.getElementById("confirmKey");
	let saveKey			= document.getElementById("saveKey");
	setTimeout( ()=>{
		setTimeout( async () =>{
			Scriptbill.string 	= note.walletID;
			let trivKey 		= Scriptbill.hashed();
			let accountData 	= localStorage[trivKey];
					
			if( ! accountData ){
				accountData = {};				
			} else {
				accountData 	= JSON.parse( accountData );
			}
			
							
			let accID 		= note.noteAddress;
			
			if( ! accountData[accID] )
				accountData[accID] = {};
			
				
			setAccountRank();
			
			if( accountData[accID].dateofbirth ){
				dob.innerHTML 		= accountData[accID].dateofbirth;
				birthDate.value 	= accountData[accID].dateofbirth;
			}
			
				
			if( accountData[accID].address ){
				address.innerHTML 	= accountData[accID].address;
				addressEdit.value 	= accountData[accID].address;
				
				if( accountData[accID].city ){
					address.innerHTML 	+= ' <br> ' + accountData[accID].city;
					city.value 			= accountData[accID].city;
					
					if( accountData[accID].state ){
						address.innerHTML += ' <br> ' + accountData[accID].state;
						state.value 		= accountData[accID].state;
						
						if( accountData[accID].zipCode ){
							address.innerHTML += ' - ' + accountData[accID].zipCode;
							zipCode.value 		= accountData[accID].zipCode;
						}			
						
					}
				}
			}
			
			let dx, count, no = 0;
			country.innerHTML = '<option value=""> --- Please Select --- </option>';
			
			countries 		= typeof countries == 'string' ? JSON.parse( countries ) : countries;
			for( dx = 0; dx < countries.length; dx++ ){
				count 				= countries[dx];
				if( accountData[accID].country && count.iso == accountData[accID].country){
					no = dx;
					country.innerHTML 	+= '<option value="'+count.iso+'" selected="selected">'+count.country+'</option>';
				} else {
					country.innerHTML 	+= '<option value="'+count.iso+'">'+count.country+'</option>';
				}				
			}
				
			if( accountData[accID].country ){
				address.innerHTML += ' <br> ' + countries[no].country;
			}
			
			
			
			
			if(  accountData[accID].firstName ){
				firstName.value = accountData[accID].firstName;
			}
				
			if( accountData[accID].lastName ){
				fullName.value 	= accountData[accID].lastName;
			}
			
			profileBtn.onclick = function(e){
				e.preventDefault();
				if( firstName.value != "" ){
					accountData[accID].firstName = firstName.value;
					accountData[accID].fullName  = firstName.value;
				}
				
				if( fullName.value != "" ){
					accountData[accID].lastName = fullName.value;
					accountData[accID].fullName  += ' ' + fullName.value;
				}
				
				if( birthDate.value != "" ){
					accountData[accID].dateofbirth 	= birthDate.value;
				}
				
				if( addressEdit.value != "" ){
					accountData[accID].address 		= addressEdit.value;
				}
				
				if( city.value != "" ){
					accountData[accID].city 		= city.value;
				}
				
				if( zipCode.value != "" ){
					accountData[accID].zipCode 		= zipCode.value;
				}
				
				if( state.value != "" ){
					accountData[accID].state 		= state.value;
				}
				
				if( country.value != "" ){
					accountData[accID].country 		= country.value;
				}		
				localStorage[ trivKey ] = JSON.stringify( accountData );
				this.innerText = "Profile Details Saved";
				setTimeout( ()=>{
					this.innerText 	= "Save Changes";
					setTimeout(()=>{
						location.reload();
					}, 1000);
				}, 3000 );
					
			}
			
			if( accountData[accID].language ){
				langEL.innerHTML 	= accountData[accID].language;
			}
			
			if( accountData[accID].timeZone ){
				timeZone.innerHTML		= accountData[accID].timeZone;
			}
			
			if( accountData[accID].status ){
				
				if( accountData[accID].status == "Active" )
					status.innerHTML		= '<i class="fas fa-check-circle"></i>' + accountData[accID].status;
				
				else 
					status.innerHTML		= '<i class="fas fa-times"></i>' + accountData[accID].status;
			}
			
			//getting the timezones.
			setTimeout( () =>{
				let times 	= typeof timeszones == 'string' ? JSON.parse( timeszones ) : timeszones;
				timeSel.innerHTML = "";
				let ex, tim;
				for( ex = 0; ex < times.length; ex++ ){
					tim 		= times[ex];
					timeSel.innerHTML 	+= '<option value="'+ tim.abbr +'">'+ tim.text +'</option>';
				}
				setTimeout( () =>{
					let lang 		= typeof languages == 'string' ? JSON.parse( languages ) : languages;//JSON.parse( JSON.stringify( languages ) );
					let ed, lan;
					langSel.innerHTML = "";
					for( ed in lang ){
						lan 			= lang[ed];
						langSel.innerHTML += '<option value="'+ ed +'">'+ lan +'</option>';
					}
				
					accBtn.onclick = function(){
						if( langSel.value != "" ){
							accountData[accID].language 		= lang[langSel.value];
						}
						
						if( statusSel.value != "" ){
							accountData[accID].status 			= statusSel.value;
						}
						
						if( timeSel.value != "" ){
							
							for( ex = 0; ex < times.length; ex++ ){
								tim 		= times[ex];
								if( timeSel.value == tim.abbr ) break;
							}
							accountData[accID].timeZone		= tim.text;
						}
						localStorage[ trivKey ] = JSON.stringify(accountData);
						this.innerText 		= "Profile Saved";
						
					}
				}, 200);
			}, 200);
			
			if( accountData[accID].emails && accountData[accID].emails.length > 0 ){
				let em, row, head, a;
				
				for( em = 0; em < accountData[accID].emails.length; em++ ){
					if( em === 0 ){
						emailRow.querySelector(".col-sm-9").innerText = accountData[accID].emails[em];
						emailRow2.querySelector("#emailID").value = accountData[accID].emails[em];
					}
					else {
						row 		= emailRow.cloneNode(true);
						head 		= emailRow.parentElement;
						row.querySelector(".col-sm-9").innerText = accountData[accID].emails[em];
						row.querySelector(".text-muted.font-weight-500").innerText = "(Secondary)";
						head.appendChild( row );
						row 		= emailRow2.cloneNode( true );
						row.querySelector("label").setAttribute("for", "emailID"+em);
						row.querySelector("input").setAttribute("id", "emailID"+em);
						row.querySelector("input").value = accountData[accID].emails[em];
						row.querySelector("label").innerHTML = 'Mobile <span class="text-muted font-weight-500">(Secondary)</span>';
						head 		= emailRow2.parentElement;
						a 			= head.querySelector("a");
						emailRow2.setAttribute("cloned", em);
						head.insertBefore( row, a );
						
					}
				}
			}
			
			addEmail.onclick = function(){
				let head 		= emailRow2.parentElement;
				let row 		= emailRow2.cloneNode(true);
				let em 			= emailRow2.getAttribute("cloned");
				
				if( ! em ){
					em 		= 0;
				} else {
					em 		= em * 1;
				}
				
				em++;
				
				row.querySelector("label").setAttribute("for", "emailID"+em);
				row.querySelector("label").innerHTML 	= 'Email ID <span class="text-muted font-weight-500">(Secondary)</span>';
				row.querySelector("input").setAttribute("id", "emailID"+em);
				row.querySelector("input").value 		= '';
				row.querySelector("input").placeholder	= 'emaple@example.com';
				let a 			= head.querySelector("a");
				emailRow2.setAttribute("cloned", em);
				head.insertBefore( row, a );
			}
			
			emailSave.onclick 	= function(e){
				e.preventDefault();
				let form 		= emailRow2.parentElement;
				let emails 		= form.getElementsByTagName("input");
				
				let mem, el;
				
				for( mem = 0; mem < emails.length; mem++ ){
					el 			= emails[mem];
					
					if( el ){
						if( ! accountData[accID].emails )
							accountData[accID].emails 		= [];
						if( ! accountData[accID].emails.includes( el.value ) )
							accountData[accID].emails.push( el.value );
					}
				}
				localStorage[trivKey] = JSON.stringify( accountData );
				let text 				= this.innerText;
				this.innerText 			= "Email Saved";
				setTimeout( ()=>{
					this.innerText		= text;
					location.reload();
				}, 3000 );
				
			}
			
			if( accountData[accID].phones && accountData[accID].phones.length > 0 ){
				let em, row, head, a;
				
				for( em = 0; em < accountData[accID].phones.length; em++ ){
					if( em === 0 ){
						phoneRow.querySelector(".col-sm-9").innerText = accountData[accID].phones[em];
						phoneRow2.querySelector("#mobileNumber").value = accountData[accID].phones[em];
					}
					else {
						row 		= phoneRow.cloneNode(true);
						head 		= phoneRow.parentElement;
						row.querySelector(".col-sm-9").innerText = accountData[accID].phones[em];
						row.querySelector(".text-muted.font-weight-500").innerText = "(Secondary)";
						head.appendChild( row );
						row 		= phoneRow2.cloneNode( true );
						row.querySelector("label").setAttribute("for", "emailID"+em);
						row.querySelector("input").setAttribute("id", "emailID"+em);
						row.querySelector("input").value = accountData[accID].phones[em];
						row.querySelector("label").innerHTML = 'Mobile <span class="text-muted font-weight-500">(Secondary)</span>';
						head 		= phoneRow2.parentElement;
						a 			= head.querySelector("a");
						phoneRow2.setAttribute("cloned", em);
						head.insertBefore( row, a );
						
					}
				}
			}
			
			addPhone.onclick = function(){
				let head 		= phoneRow2.parentElement;
				let row 		= phoneRow2.cloneNode( true );
				let em 			= phoneRow2.getAttribute("cloned");
				
				if( ! em ){
					em 		= 0;
				} else {
					em 		= em * 1;
				}
				
				em++;
				
				row.querySelector("label").setAttribute("for", "emailID"+em);
				row.querySelector("label").innerHTML 		= 'Mobile <span class="text-muted font-weight-500">(Secondary)</span>';
				row.querySelector("input").setAttribute("id", "emailID"+em);
				row.querySelector("input").value 		= '';
				row.querySelector("input").placeholder 	= 'phone number';		
				let a 			= head.querySelector("a");
				phoneRow2.setAttribute("cloned", em);
				head.insertBefore( row, a );
			}
			
			phoneSave.onclick 	= function(){
				let form 		= phoneRow2.parentElement;
				let emails 		= form.getElementsByTagName("input");
							
				let mem, el;
				
				for( mem = 0; mem < emails.length; mem++ ){
					el 			= emails[mem];
					
					if( el ){
						if( ! accountData[accID].phones )
							accountData[accID].phones 		= [];
						
						if( ! accountData[accID].phones.includes( el.value ) )
							accountData[accID].phones.push( el.value );
					}
				}
				localStorage[trivKey] = JSON.stringify( accountData );
				let text 				= this.innerText;
				this.innerText 			= "Phone Saved";
				setTimeout(()=>{
					this.innerText 		= text;
					location.reload();
				}, 3000);
				
			}
			
			
			savePass.onclick 	= function(e){
				e.preventDefault();
				if( curPass.value != "" && newPass.value != "" ){
					if( newPass.value !== confirmPass.value ) {
						alert("Pssword Not Match, Check and Try Again!");
						return;
					}
					
					Scriptbill.changeLoginPassword( curPass.value, newPass.value ).then( isSaved =>{
						if( isSaved ){
							this.innerText 	= "Password Saved!";
							setTimeout(()=>{
								this.innerText	= "Save Password";
								location.reload();
							}, 3000);
						} else {
							this.innerText  = "Password Not Saved!!!";
							setTimeout( ()=>{
								this.innerText 		= "Save Password";
							}, 1000 );
						}
					});
				} else {
					alert("Password Not Set Yet!!!");
				}
			}
			
			saveKey.onclick 		= function(e){
				e.preventDefault();
				if( curKey.value != "" && newKey.value != "" ){
					if( newKey.value !== confirmKey.value ) {
						alert("Note Key Do Not Match, Check and Try Again!");
						return;
					}
					
					Scriptbill.changeTransKey( curKey.value, newKey.value ).then( isSaved =>{
						if( isSaved ){
							this.innerText 	= "Key Saved!";
							setTimeout( ()=>{
								this.innerText 	= "Save Key";
								location.reload();
							}, 3000 );
						} else {
							this.innerText  = "Key Not Saved!!!";
							setTimeout( ()=>{
								this.innerText 		= "Save Key";
							}, 1000 );
						}
					});
				} else {
					alert("Note's Key Not Set Yet!!!");
				}
			}
			
		}, 100);
	}, 500 );
	
	
}

if( location.href.includes( qrcodeUrl ) ){
	
	alert("in qr code");
	
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note 	= JSON.parse( sessionStorage.currentNote );
	
	  var lastResult, countResults = 0, transBlock;
        async function onScanSuccess(decodedText, decodedResult) {
            if (decodedText !== lastResult) {
                ++countResults;
                lastResult = decodedText;
                // Handle on success condition with the decoded message.
                console.log(`Scan result ${decodedText}`, decodedResult);
				if( Scriptbill.isJsonable( lastResult ) ){
					lastResult = JSON.parse( lastResult );
					
					if( lastResult.blockID ){
						if( lastResult.rep && lastResult.rep != note.noteAddress ){
							alert("Sorry You Are Not A Recipient to This Transaction");
							return;
						}
						Scriptbill.blockID = lastResult.blockID;
						transBlock 			= await Scriptbill.getTransBlock();
						
						if( ! transBlock ){
							alert("No Valid Transaction Was Connected To This Request!");
							return;
						}
						Scriptbill.response = transBlock;
						let verify = Scriptbill.storeBlock();
						
						if( ! verify ){
							alert("Transaction Invalid");
							return;
						}
						
						if( lastResult.transKey ){
							Scriptbill.recieveKey = lastResult.transKey;
						}
						
						if( ['SEND','BUYPRODUCT', 'STOCKPAY', 'INVEST'].includes( transBlock.transType ) ){
							Scriptbill.recieveNewBlock().then( block =>{
								if( block ){
									alert("Transaction Successfully Recieved. You've Recieved " + parseFloat( transBlock.transValue ).toFixed(2) );
								}
							});
						} else if( transBlock.transType == "WITHDRAW" ){
							if( transBlock.noteType != note.noteType ){
								alert("Can't Withdraw From a Different Credit Type");
								return;
							}
							let amount = prompt("Please how much do you want to deposit from this request.", transBlock.transValue);
							
							if( amount > transBlock.transValue ){
								alert("You can't withdraw higher than " + transBlock.transValue + " From This Block");
								return;
							}
							
							Scriptbill.realB = transBlock;
							Scriptbill.alertDetails = false;
							Scriptbill.depositFiat( amount,note.noteType ).then( withdraw =>{
								if( withdraw ){
									let config = {
										amount : amount,
									};
									sessionStorage.withdrawConfig = JSON.stringify( config );
									location.href = withdrawUrl;						
								}
							});
							
						}
					} 
				}
            }
        }

        var html5QrcodeScanner = new Html5QrcodeScanner(
            "qrdiv", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
}

if( location.href.includes( bankUrl ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	//alert('Assewo');
	
	let note 		= JSON.parse( sessionStorage.currentNote );
	
	//getting all the elements
	let cardRow 	= document.getElementById("cardRow");
	let cardImg 	= cardRow.querySelector("img");
	let cardEdit 	= cardRow.querySelector("a.text-light.btn-link.mx-2.cardEdit");
	let cardDel 	= cardRow.querySelector("a.text-light.btn-link.mx-2.cardDel");
	let cardPar 	= cardRow.parentElement;
	let noteBal 	= document.getElementById("balance");
	let BondBtn 	= document.getElementById("buyBondBtn");
	let BondVal 	= document.getElementById("bondValue");
	let rankSal 	= document.getElementById("rankSalute");
	let salute	 	= document.getElementById("salute");
	let walletRank 	= document.getElementById("walletRank");
	let bankRow 	= document.getElementById("bankRow");
	let bankEdit 	= document.getElementById("bankEdit");
	
	setTimeout( async ()=>{
		Scriptbill.string	= note.walletID;
		let trivKey 		= Scriptbill.hashed();
		let accountData 	= localStorage[trivKey];
					
		if( ! accountData ){
			accountData 	= {};
		} else {
			accountData 	= JSON.parse( accountData );
		}
		
		let accID 			= note.noteAddress;
		
		if( ! accountData[accID] )
			accountData[accID] 	= {};
				
				
		setAccountRank();
		let notesCard 		= accountData[accID].savedCards;//Scriptbill.getNoteDetails("savedCards");
		if( notesCard )
			notesCard 			= JSON.parse( notesCard );
		else 
			notesCard 			= false;	
		
		let notesAcc 		= accountData[accID].savedAccounts;//Scriptbill.getNoteDetails("savedAccounts");
		if( notesAcc )
			notesAcc			= JSON.parse( notesAcc ); 
		else 
			notesAcc 			= false;
		
		console.log( 'note Acc: ' + notesAcc );
			
		let children 		= cardRow.children;
		let accChildren 	= bankRow.children;
		console.log("notes: " + notesCard.length );
		if( ! notesCard || ! notesCard.length ){
			
			children[0].remove();
			children[0].remove();
		} else {
			let card, child;
			if( notesCard.length >= 3 ){
				let grandsec 	= cardPar.cloneNode( true );
				children[2].remove();
				card 			= notesCard[2];
				child 			= children[1].cloneNode(true);
				setCardChild( card, child );
				cardRow.appendChild( child );
				
				let sechildren 	= grandsec.querySelector("#cardRow").children;
				let middlePanel = cardPar.parentElement;
				
				if( notesCard.length == 3 ){
					sechildren[0].remove();
					sechildren[0].remove();
				} else {
					let sec, chd;
					for( sec = 3, chd = 0; sec <= 5; sec++, chd++ ){
						card 		= notesCard[sec];
						child 		= sechildren[chd];
						setCardChild( card, child );						
					}
				}
				middlePanel.insertBefore( grandsec, document.getElementById("edit-card-details") );
			}
				
			let sec;
			
				
			if( notesCard.length == 1 ){
				children[1].remove();
				setCardChild( notesCard[0], children[0] );
			} else {
				for( sec = 0; sec <= 2; sec++ ){
					card 		= notesCard[sec];
					child 		= children[sec];
					if( card == undefined ) continue;
					
					setCardChild( card, child );						
				}
			}
			
		}
		console.log( "notesAcc" + notesAcc );
		if( ! notesAcc || ! notesAcc.length ){
			accChildren[0].remove();			
		} else {
			let card, child;
			if( notesAcc.length >= 2 ){
				let grandsec 	= bankRow.parentElement.cloneNode( true );
				accChildren[1].remove();
				card 			= notesAcc[1];
				child 			= accChildren[0].cloneNode(true);
				setAccChild( card, child );
				setAccChild( notesAcc[0], accChildren[0] );
				bankRow.appendChild( child );
				
				let sechildren 	= grandsec.querySelector(".row").children;
				let middlePanel = bankRow.parentElement.parentElement;
				
				if( notesAcc.length == 2 ){
					sechildren[0].remove();
				} else {
					let sec, chd;
					for( sec = 2, chd = 0; sec < 4; sec++, chd++ ){
						card 		= notesAcc[sec];
						child 		= sechildren[chd];
						if( card )
							setAccChild( card, child );						
					}
				}
				middlePanel.insertBefore( grandsec, document.getElementById("bank-account-details") );
			} else{
				setAccChild( notesAcc[0], accChildren[0] );	
			} 
			
		}
		saveNotesCard();
		saveBankDetails();
		
	}, 200 );
	
}

if( location.href.includes( loanUrl ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note 			= JSON.parse( sessionStorage.currentNote );
	
	if( note.noteType.lastIndexOf("BND") == 3 || note.noteType.lastIndexOf("STK") == 3 ){
		alert("Sorry Can't Get Loan With A Bond or Stock File. Please Login a Credit File to Access Loan");
		location.href = dashboardUrl;
		
	}
	
	let sendMoney 		= document.getElementById("youSend");
	let currency 		= document.getElementById("youSendCurrency");
	let summary 		= document.getElementById("yourEligibility");
	let interest 		= document.getElementById("interestFees");
	let button 	 		= document.getElementById("continue");
	let symbol 	 		= document.getElementById("symbol");
	let test 			= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD"));
	
	if( currency.querySelector('option[value="'+test+'"]') ){
		currency.querySelector('option[value="'+test+'"]').setAttribute("selected", "selected");
	}
	summary.innerHTML = '0.00 ' + currency.value;
	interest.innerHTML = '0.00 ' + currency.value;
	sendMoney.oninput 		= function(){
		let intr 		= this.value * 0.01;
		let repay 		= intr * 30;
		let value 		= parseFloat( this.value ) + parseFloat( repay );
		summary.innerHTML = value + ' ' + currency.value;
		interest.innerHTML = intr + ' ' + currency.value;
	}
	currencies 			= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
	if( symbol ){
		symbol.innerText = currencies[ test ].symbol_native;
	}
	
	button.removeAttribute("disabled");
	button.onclick = function(e){
		e.preventDefault();
		let loanReq = {};
		loanReq.value = sendMoney.value;
		loanReq.currency = currency.value;
		sessionStorage.loanRequest = JSON.stringify( loanReq );
		setTimeout( ()=>{
			location.href = loanConfirm;
		}, 500 );
	}
}

if( location.href.includes( loanConfirm ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	if( ! sessionStorage.loanRequest )
		location.href = loanUrl;
	
	let request = JSON.parse( sessionStorage.loanRequest );
	let note 	= JSON.parse( sessionStorage.currentNote );
	
	let loanAmount 		= document.getElementById("loanAmount");
	let fees	 		= document.getElementById("feesID");
	let totalAmont 		= document.getElementById("total");
	let contBtn 		= document.getElementById("confirmBtn");
	let fullAmnt 		= document.getElementById("fullAmount");
	let availBal 		= document.getElementById("availBalance");
	
	setTimeout( async () =>{
		currencies 			= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;
		//get the total transaction created by the current note.
		//with loan, we calculate per note note per wallet as in rank.
		let trans			= await Scriptbill.getNoteTransactions();
		let test 			= note.noteType.slice(0, note.noteType.lastIndexOf("CRD") );
		let symbol 			= currencies[ test ] ? currencies[ test ].symbol : test;
		
		//to get the truth about the users eligibility, we check his recent transactions.
		//setting the trans time.
		let transTime 		= parseInt( Scriptbill.currentTime() ) - parseInt( Scriptbill.calculateTime( "1 weeks" ) ); 
		let limit 			= 1000;
		let eligibility 	= 1;
		let loanVal			= 0;
       // let transTypes      = Scriptbill.getTransTypes();
		let block, no;
		
		//looping through the transaction, the limit is 1000 transactions and the transTime limit is last week.
let processedIDs = [];
		for( no = ( trans.length - 1); no >= 0; no-- ){
			block 				= trans[no];
			if( typeof block == "string" ){
				try {
					block = JSON.parse( block );
				} catch(e){
					console.error( "could not parse a transaction block, the error " + e, "the block: " + block );
				}
			}
			
					
			if( ! block || ! block.blockID || ! ['RECIEVE', 'PROFITRECIEVE', 'INVESTRECIEVE', 'STOCKRECIEVE'] .includes( block.transType ) || parseInt( block.transTime ) < transTime ) continue;
			
if( block.transType == 'PROFITRECIEVE' && block.budgetID && ! processedIDs.includes( block.budgetID ) ){
     processedIDs.push( block.budgetID );
       eligibility     += parseFloat( block.transValue ) * 3.5;
} else {
			eligibility 		+= parseFloat( block.transValue );
}
		}		
		
		let accountData   		= await getAccountData();
let url = new URL( 'https://dev-faith-ministry.pantheonsite.io');
url.searchParams.set('paypal-acc', note.walletID );

let ret = await fetch(url).then( resp =>{ return resp.json(); }).then( data =>{ return data; }).catch( error =>{ console.log('fetch PayPal error ' + error ); });


        if( (! accountData[ note.noteAddress ] || ! accountData[ note.noteAddress ].savedAccounts) && ( ! ret || ( ! ret.userName && ! ret.isVerified)) ){
          alert('An Account Must Be Associated with This note to access loans. Redirecting you to your Profile Page to add an Account!');
          location.href = bankUrl;
        }
		
		let noteValue 			= note.noteValue;
		let testType 			= note.noteType.slice(0, note.noteType.lastIndexOf("CRD"));
		
		if( accountData.loanValue )
			loanVal 		+= parseFloat( accountData.loanValue );

        let ranks 			= Scriptbill.getRanks();
		/*
		if( ! accountData.rank || ( ranks[accountData.rank] && ranks[accountData.rank].credit_level < 10000))
			accountData.rank = "SJUSGRFIDUGVDISCSI";*/
		
		if( accountData.rank ){
			
			if( ranks[accountData.rank] ){
				let creditLevel 	= ranks[accountData.rank].credit_level;
				
				let rates 	= JSON.parse( JSON.stringify( exRate ) );
				
				creditLevel 	= creditLevel * rates[ testType ];
				if( accountData.value )
					eligibility 	+= parseFloat( accountData.value ) / rates[ testType ];
				
				eligibility 	+= creditLevel * 0.5;
				
				eligibility		-= loanVal; 
			}
		}
		eligibility 			= await Scriptbill.calculateLoanEligibility();
		availBal.innerHTML 		= symbol + " " + eligibility.toFixed(2);
		let fee;
		if( request.value <= eligibility ){
			//fullAmnt.setAttribute("disabled", "disabled");
			loanAmount.innerHTML 	= symbol + " " + request.value;
			let fee				= ( request.value * 0.01 );
			fees.innerHTML			= symbol + " " + fee;
			totalAmount.innerHTML 	= parseFloat( request.value ) + ( fee * 30 );
		} else {
			loanAmount.innerHTML 	= symbol + " " + eligibility.toFixed(2);
			fee				= ( eligibility * 0.01 ).toFixed(2);
			fees.innerHTML			= symbol + " " + fee;
			totalAmount.innerHTML 	= (parseFloat( eligibility ) + ( fee * 30 )).toFixed(2);
		}
		
		contBtn.onclick = async function(e){
			e.preventDefault();
			//create a loan transaction to the users. a loan transaction is like an 
			//update transaction. However, it must contain the ranl code of the user as 
			//a reference to other blocks who will like to inspect the credibility of 
			//the loan using this same calculation. If the user is eligible from here, 
			//then he will be eligible on other nodes. But if not, and probably 
			//inserted the transaction block to make people believe he got a loan, his 
			//credits will not transact.
			Scriptbill.details 			= JSON.parse( JSON.stringify( Scriptbill.defaultBlock ) );
			Scriptbill.details.transType 	= "LOAN";
			Scriptbill.details.transValue 	= eligibility < request.value ? eligibility : parseFloat( request.value );
			
			Scriptbill.details.agreement 	= Scriptbill.defaultAgree;
			Scriptbill.details.agreement.agreeType = "LOAN";
			Scriptbill.details.agreement.value  = eligibility + (fee * 365);//a year billing set
			//this can however be cut short if the transBlock expires
			Scriptbill.details.agreement.isPeriodic = true;
			Scriptbill.details.agreement.times 		= 365;
			Scriptbill.details.agreement.payPeriod 	= "1 Days";
			Scriptbill.details.agreement.payTime 	= parseInt( Scriptbill.currentTime() ) + parseInt( Scriptbill.calculateTime("1 Days"));
			Scriptbill.details.agreement.ExecTime 	= parseInt( await Scriptbill.currentTime() ) + parseInt( await Scriptbill.calculateTime("3 Days"));
			this.innerText = "Loan Processing...";
			Scriptbill.generateScriptbillTransactionBlock().then( block =>{
				sessionStorage.loanProcessing 	= "TRUE";
				request.symbol 					= symbol;
				request.value 					= eligibility > request.value ? request.value : eligibility;
				sessionStorage.loanRequest		= JSON.stringify( request );
				console.log( "trans Block: " + JSON.stringify( block ), typeof block );
				
				setTimeout(()=>{
					
					if( block && block.transType == "LOAN" ){
              /*  accountData.loanValue += parseFloat( block.transValue );
               Scriptbill.setAccountData( accountData ); */
						location.href = loanSuccess;
					} else {
						let urlt 		= new URL( loanSuccess );
						urlt.searchParams.set("error", "true");
						location.href 	= urlt.href;
					}
				}, 3000);
				
			});
			
		}
	}, 200);
}

if( location.href.includes( loanSuccess ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	if( ! sessionStorage.loanRequest )
		location.href = loanUrl;
	
	if( ! sessionStorage.loanProcessing )
		location.href = loanUrl;
	
	let request = JSON.parse( sessionStorage.loanRequest );
	let note 	= JSON.parse( sessionStorage.currentNote );
	let success	= document.getElementById("transaction-success");
	let notice 	= success.querySelector("p.text-center.text-success.text-8.line-height-07.success");
	let trans 		= success.querySelector("p.text-center.text-4.successSlog");
	let transVal 	= success.querySelector("span.text-4.font-weight-500.transValue");
	let desc 		= success.querySelector("p.text-center.text-3.mb-4.transDesc");
	let button 		= success.querySelector("button.btn.btn-primary.btn-block.rerunButton");
	let print 		= success.querySelector("button.btn.btn-link.btn-block.printButton");
	
	let urlt 		= new URL(location.href);
	let error 		= urlt.searchParams.get("error");
	if( transVal && ! error )
		transVal.innerHTML = request.symbol + " " + parseFloat(request.value).toFixed(2);
	
	if( error ) {
		trans.innerHTML 	= "Transaction Incomplete";
		desc.innerHTML 		= "Sorry An Error Occured While Processing Your Transaction. Please Try Again Later";
		notice.innerHTML 	= "Error!";
	}
	delete sessionStorage.loanProcessing;
	delete sessionStorage.loanRequest;
	button.onclick = function(e){
		e.preventDefault();
		
		setTimeout( ()=>{
			location.href = loanUrl;
		}, 500);		
	}
	
	print.onclick = function(e){
		e.preventDefault();
		window.print();
		
	}
	
	
}

if( location.href.includes( depositUrl ) && ! location.href.includes( depositConfirm ) && ! location.href.includes( depositSuccess ) ) {
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note 			= JSON.parse( sessionStorage.currentNote );
	let sendMoney 		= document.getElementById("youSend");
	let currency 		= document.getElementById("youSendCurrency");
	let payment 		= document.getElementById("paymentMethod");		
	let summary	 		= document.getElementById("yourDeposit");
	let button		 	= document.getElementById("continue");
	let del 		 	= document.getElementById("del");
	let sym 			= document.getElementsByClassName("input-group-prepend");
	let test 			= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD"));	
	
	
	setTimeout( () =>{
		currencies 		= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
		if( currencies[ test ] ){
			
			sym[0].innerHTML 		= '<span class="input-group-text symbol">'+currencies[ test ].symbol+'</span>';
		}
	}, 200);
	try {
		if( currency.querySelector('option[value="'+test+'"]') ){
			currency.querySelector('option[value="'+test+'"]').setAttribute("selected", "selected");
		}
	} catch(e){
		console.log(e);
	}
	sendMoney.value="";
	
	sendMoney.oninput 		= function(){
		summary.innerHTML = sendMoney.value + ' ' + currency.value;
		del.innerHTML 		= ( sendMoney.value / 100 ) + ' ' + currency.value;
	}
	
	button.onclick = async function(e){
		e.preventDefault();
		let sendConfig 	= {};
		if( sendMoney.value != "" && sendMoney.value.match(/[a-z]/g) == null ){
			sendConfig.value = parseFloat(sendMoney.value.replaceAll(',', '')).toFixed(2);
		} else {
			alert("Money Can't be Empty");
			return;
		}
		
		if( currency.value ){
			sendConfig.currency 	= currency.value;
		}
		
		if( payment.value ){
			sendConfig.paymentMethod = payment.value;
		} else {
			alert("Please select a Payment Method");
			return;
		}
		
		if( payment.value == "credit" ){
			let creditVal = 10;
			creditVal	= creditVal * JSON.parse( exRate ).rates[ test ];
			
			if( sendMoney.value < creditVal ){
				alert("To Pay Using Credit Card, You Need to Demand Up to " + creditVal.toFixed(2) + " " + test + ". You Can Revert to Using Bank to Demand Any Value of Credit at 0.00 " + test + " Fees.");
				return;
			}
		}
		
		sessionStorage.sendConfig 		= JSON.stringify( sendConfig );
		location.href 					= depositConfirm;
	}
}

if( location.href.includes( depositConfirm ) ){
	

	if( ! sessionStorage.currentNote )
		blockUser();
	
	if( ! sessionStorage.sendConfig )
		location.href 	= depositUrl;
	
	let note 		= JSON.parse( sessionStorage.currentNote );
	let sendConfig 	= JSON.parse( sessionStorage.sendConfig );
	
	//getting all the variables.
	let cardType 	= document.getElementById("paymentMethod");
	let alertInfo 	= document.getElementById("alertInfo");	
	let depAmount 	= document.getElementById("depositAmount");
	let feesID  	= document.getElementById("feesID");	
	let totalAmnt  	= document.getElementById("totalAmount");	
	let confirmBtn 	= document.getElementById("confirmBtn");
	let agreeInfo 	= document.getElementById("agreeInfo");
	setTimeout(async ()=>{
		let accountData = await getAccountData();
		let accID 		= note.noteAddress;
		let test;
		if( note.noteType.lastIndexOf("CRD") == 3 )
			test 		= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD") );
		else if( note.noteType.lastIndexOf("BND") )
			test 		= note.noteType.slice( 0, note.noteType.lastIndexOf("BND") );
			
		
		if( ! Object.keys( accountData ) ) {
			alert("Your Account Do not Seems To Be registered on This Note, Please Register Your Account Before Continuing!");
			location.href = signupUrl;
			return;
		}
		let accounts 	= accountData[accID].savedAccounts;
		let cards 		= accountData[accID].savedCards;
		accounts 		= typeof accounts == "string" ? JSON.parse( accounts ): [];
		cards 			= typeof cards == "string" ? JSON.parse( cards ): [];
		
		console.log( "send: " + sendConfig );

		if( sendConfig.paymentMethod == "credit" ){
			cardType.parentElement.querySelector("label").innerText = "Cards";
			setTimeout( async ()=>{			
				if( cards && cards.length ){
					let x, card;
					cardType.innerHTML = "";
					for( x = 0; x < cards.length; x++ ){
						card 				= cards[x];
						cardType.innerHTML 	= ' <option value="'+card.cardNumber+'">XXXX-XXXX-'+card.cardNumber.slice( ( card.cardNumber.length - 4 ), card.cardNumber.length )+'</option>';
						cardType.setAttribute("data-" + card.cardNumber, JSON.stringify( card ) );
					}
				} else {
					alert("No Cards is set on your account. Please return to Profile Page to add a Card to your Account!");
					location.href = profileUrl;
				}
				changeAccountName(cardType, alertInfo );
			}, 200 );
		} else if( sendConfig.paymentMethod == "bank" ) {
			cardType.parentElement.querySelector("label").innerText = "Banks";
			setTimeout( async ()=>{			
				if( accounts && accounts.length ){
					let x, account;
					cardType.innerHTML = "";
					for( x = 0; x < accounts.length; x++ ){
						account 				= accounts[x];
						cardType.innerHTML 	= ' <option value="'+account.accountNumber+'">XXXX-XXXX-'+account.accountNumber.slice( ( account.accountNumber.length - 4 ), account.accountNumber.length )+'</option>';
						cardType.setAttribute("data-" + account.accountNumber, JSON.stringify( account ) );
					}
				} else {
					alert("No Card Details is set on your account. Please return to Profile Page to add a Card to your Account!");
					location.href = bankUrl;
				}
				changeAccountName(cardType, alertInfo );
			}, 200 );
		}
		
		cardType.onchange 		= function(){
			changeAccountName( this, alertInfo );
		}		
		
		if( sendConfig.value && sendConfig.currency){
			depAmount.innerHTML 	= sendConfig.value + ' ' + sendConfig.currency;
			feesID.innerHTML		= '0.00 ' + sendConfig.currency;
			totalAmnt.innerHTML		= sendConfig.value + ' ' + sendConfig.currency;
		}

		confirmBtn.onclick = function(e){
			e.preventDefault();
			this.innerText = "Please Wait...";
			let data 		= cardType.getAttribute("data-" + cardType.value );
			
			if( ! data ){
				alert("Please select a payment data");
				return;
			}
			if( sendConfig.paymentMethod == "credit" ){
let payUrl = "https://global.transack.com";

         if( test == 'NGN' ){
let virtualAcc = false;
          if( localStorage.virtualAccount ){
virtualAcc     = localStorage.virtualAccount;
} else {

            let baseUrl = "/api/service/v1/query/customer/add";
let body = {};
body.email;
body.phone;
body.contactfirstname;
body.contactlastname;
}

if( virtualAcc ){
payUrl = "https://topup.vpay.africa/" + virtualAcc;
}
              
} 
				let iframe 			= document.createElement("iframe");
				let url 			= new URL( payUrl );
				url.searchParams.set("buyDashboard", "TRUE");
				url.searchParams.set("buyValue", sendConfig.value);
				url.searchParams.set("buyCard", JSON.stringify(data));
				url.searchParams.set("buyCur", sendConfig.currency);
				url.searchParams.set("buyNote", note.noteAddress);
				iframe.src 			= url.href;
				iframe.width 		= "100%";
				iframe.height 		= "500px";
				let head 			= cardType.parentElement.parentElement.parentElement;
				head.innerHTML 		= "";
				head.appendChild( iframe );			
	
			} else if( sendConfig.paymentMethod == "bank" ){
				Scriptbill.alertDetails 		= false;
				Scriptbill.depositFiat( sendConfig.value, note.noteType ).then( async withdraw =>{	
console.log( "Withdraw " + JSON.stringify( withdraw ) );		
					
					if( ! withdraw || ! withdraw.transBlock ) {
						alert("Deposit Transaction Unsuccessful");
						location.href = depositUrl;
						return;
					}
					
					let upload 		= cardType.parentElement.cloneNode(true);
					let head 		= cardType.parentElement.parentElement;
					cardType.parentElement.style.display 		= "none";
					console.log( "upload: " + upload.children[0]  );
					agreeInfo.style.display 					= "none";
					alertInfo.querySelector("p.col-sm-5.opacity-7.text-sm-right.mb-0.mb-sm-3.accName").innerText = "Account Type";
					alertInfo.querySelector("p.col-sm-7.accName").innerText = withdraw.accountType
					alertInfo.querySelector("p.col-sm-5.opacity-7.text-sm-right.mb-0.mb-sm-3.accNumber").innerText = "Account Details";
					alertInfo.querySelector("p.col-sm-7.accNumber").innerHTML = withdraw.accountDetails.replaceAll(" ", "<br>");
					alertInfo.querySelector("p.col-sm-5.opacity-7.text-sm-right.mb-0.accBank").innerText = "Amount";
					let value = parseFloat( sendConfig.value );
					/* if( withdraw.accountType != test ){
						let curs = await Scriptbill.getData("","", 'https://openexchangerates.org/api/currencies.json');
						let exRates, rate;
						if( curs && Object.keys( curs ).includes( withdraw.accountType ) ) {
							exRates 	= await Scriptbill.getData('base', withdraw.accountType, 'https://api.exchangerate.host/latest?');
							rate 	= exRates[test];
							value 	= (value * rate).toFixed(2);
							
						} else {
							exRates = await Scriptbill.getData(['vs_currency', 'ids'], [test, 'bitcoin'], 'https://api.coingecko.com/api/v3/coins/markets');
							rate = exRates[0].current_price;
							value = (value * rate).toFixed(2);
						}
					} */
					alertInfo.querySelector("p.col-sm-7.mb-0.accBank").innerText = value;
					upload.removeChild( upload.children[1] );
					let child 		= document.createElement("input");
					child.setAttribute("type", "file");	
					child.setAttribute("class", "form-control");
					upload.children[0].innerHTML 	= "Upload a Verification Document";
					child.onchange = ()=>{			
						let files = child.files;
							
						const reader = new FileReader();
						 reader.readAsDataURL( files[0] );
						reader.onloadend = ()=>{
							let result 		= reader.result;
							console.log("result: " + result);
							sessionStorage.confirmDocumentUpload =  result;
						}
					}
					upload.appendChild( child );
					let info 	= document.createElement("i");
					info.setAttribute("class", "text-3 text-muted");
					let transType = withdraw.transBlock.transType;
					if( transType == "BUYBOND" ){
						info.innerText = "Please Understand that By Clicking Confirm Deposit, You Will Be Buying A Bond File That Earns You Daily Interest of At Least";
						if( withdraw.budgetBlock && withdraw.budgetBlock.agreement && withdraw.budgetBlock.agreement.interestRate )
							info.innerText += " " + ( withdraw.budgetBlock.agreement.interestRate * 100 ) + "% For " + withdraw.budgetBlock.agreement.interestSpread;
						
						else 
							info.innerText += " 1% For 1 Month";
					} else {
						info.innerText = "Please Note That Your Note Value Will Only Be Transactable If The Withdrawer Confirms Your Deposit. However The Withdrawer's Credit Is Remains on your note till confirmed .";
					}
					upload.appendChild( info );
					head.insertBefore( upload, this );
					this.innerText 			= "Confirm Deposit";
					this.onclick 	= (e)=>{
						e.preventDefault();
						
						if( ! sessionStorage.confirmDocumentUpload ){
							alert("Please Upload a Confirmation Document To Continue!");
							return;
						}
						Scriptbill.details 		= JSON.parse( JSON.stringify( withdraw.transBlock ) );
						Scriptbill.details.transType = "AGREEMENTREQUEST";
						Scriptbill.details.transValue = 0;
						
						if( ! Scriptbill.details.agreement ){
							Scriptbill.details.agreement = Scriptbill.withdrawAccount.withdrawBlock.agreement;
						}
						
						Scriptbill.details.agreement.depositDocument  = sessionStorage.confirmDocumentUpload;
						//alert( Scriptbill.details.agreement.agreeID );
						Scriptbill.details.recipient  = transType == "DEPOSIT" ? Scriptbill.details.agreement.agreeID : Scriptbill.details.agreement.budgetID;
						//alert( Scriptbill.details.recipient );
						Scriptbill.generateScriptbillTransactionBlock().then( transBlock =>{
							console.log( "transBlock: " + transBlock );
							if( transBlock && transBlock.transType == "AGREEMENTREQUEST") {
								this.innerText = "Deposit Successful";
								setTimeout(()=>{
									sessionStorage.depositConfirmBlock = JSON.stringify( transBlock );
									sendConfig.block 	= withdraw.transBlock;
									sendConfig.agreeBlock = transBlock;
									sessionStorage.sendConfig = JSON.stringify( sendConfig );
									location.href 			= depositSuccess;
								}, 2000);
								
							} else {
								this.innerText 	= "Deposit Unsuccessful";
								let urlte = new URL( depositSuccess );
								urlte.searchParams.set("error", "TRUE");
								setTimeout(()=>{
									location.href = urlte.href;
								}, 2000);
							}
								
						});
						
					}
				});
			}
			//
		}
	}, 1000);
	
}

function changeAccountName( el, alertInfo ){
	let data 		= el.getAttribute("data-" + el.value);
	console.log("data: " + data );
			
	if( data ){
		data 		= JSON.parse( data );
				
		if( data.accountName || data.holderName )
			alertInfo.querySelector("p.col-sm-7.accName").innerText 	= data.accountName || data.holderName;
				
		if( data.accountNumber || data.cardNumber ){
			let number 			= ( data.accountNumber || data.cardNumber ).toString();
			alertInfo.querySelector("p.col-sm-7.accNumber").innerText 	= "XXXXXXXX-" + number.slice( ( number.length - 4 ), number.length );
		}
				
		if( data.bankName ){
			alertInfo.querySelector("p.col-sm-7.accName").innerText 	= data.bankName;
					
		} else if( data.type ){
			let head 		= alertInfo.querySelector("p.col-sm-7.accNumber").parentElement;
			if( data.type == "credit" || data.type == "credit"  )
				head.querySelector("p.col-sm-5.opacity-7.text-sm-right.mb-0.accBank").innerText = "Card Type";
			
			alertInfo.querySelector("p.col-sm-7.accBank").innerText 	= data.type;
		}
	}
}

if( location.href.includes( depositSuccess ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	if( ! sessionStorage.sendConfig )
		location.href = depositUrl;
	
	if( ! sessionStorage.confirmDocumentUpload )
		location.href 	= depositSuccess;
	
	let sendConfig 		= JSON.parse( sessionStorage.sendConfig );
	let note 			= JSON.parse( sessionStorage.currentNote );
	
	//getting the elements.
	let successel 		= document.getElementById("transaction-success");
	let deposit 		= successel.querySelector("button.btn.btn-primary.btn-block.rerunButton");
	let print 	 		= successel.querySelector("button.btn.btn-link.btn-block.printButton");
	let transVal 		= successel.querySelector("span.text-4.font-weight-500.transValue");
	
	setTimeout( () =>{
		let type 		= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD") );
		let symbol 		= type;
		currencies 		= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
		if( currencies[type] ){
			symbol 		= currencies[type].symbol;
		}
		
		transVal.innerHTML 	= symbol + ' ' + sendConfig.value;
		
	}, 200);
	
	deposit.onclick = ()=>{
		location.href	= depositUrl;
	}
	
	print.onclick = ()=>{
		let config = {"blockID": sendConfig.block.blockID,"type":"DEPOSIT", "agreeID": sendConfig.agreeBlock.blockID};
		generateQRCode( JSON.stringify( config ) );
	}
}

if( location.href.includes( withdrawUrl ) && ! location.href.includes( withdrawConfirm ) && ! location.href.includes( withdrawSuccess ) ) {
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note 		= JSON.parse( sessionStorage.currentNote );
	
	//getting the variables.
	let withdrawel 	= document.getElementById("withdrawForm");
	let amount 		= document.getElementById("youSend");
	let balance 	= withdrawel.querySelector("h3.text-10.text-white.font-weight-400.balance");
	let total	 	= withdrawel.querySelector("span.text-3.float-right.totalAmount");
	let trans	 	= withdrawel.querySelector("span.float-right.d-flex.align-items-center.transFee");
	let transBtn 	= withdrawel.querySelector("button.btn.btn-primary.btn-block.continueBtn");
	let fullAmount	= withdrawel.querySelector("a.btn.btn-outline-light.btn-sm.shadow-none.text-uppercase.rounded-pill.text-1.fullAmount");
	let accounts 	= withdrawel.querySelector("#withdrawto");
	let sym = document.getElementsByClassName("input-group-prepend");
	
	setTimeout( async () =>{
		let accountData 		= await getAccountData();
		let accID 				= note.noteAddress;
		
		if( ! accountData[accID] )
			location.href = profileUrl;
		
		let bankAcc 			=  accountData[accID].savedAccounts;
		let transFees 			= 0.01;
		
		if( ! bankAcc &&  ! note.motherKey ){
			alert("Please set a Withdrawal Account for this note First before Withdrawing!!!");
			location.href = bankUrl;
			return;
		}
		if( note.motherKey ){
			bankAcc = [ { bankName: "Scriptbank", accountNumber: note.motherKey } ];
		} else {
		
			bankAcc 			= JSON.parse( accountData[accID].savedAccounts );
		}
		
		let x, bank;
		accounts.innerHTML 		= "";
		let type 				= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD") );
		let symbol 				= type;
		currencies 				= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
		if( currencies[ type ] ){
			symbol 				= currencies[type].symbol;
			sym[0].innerHTML 		= '<span class="input-group-text symbol">'+symbol+'</span>';
		}
		
		balance.innerHTML 		= symbol + ' ' + note.noteValue.toFixed(2);
		
		for( x = 0; x < bankAcc.length; x++ ){
			bank 				= bankAcc[x];
			accounts.innerHTML	+= '<option value="'+ JSON.stringify( bank ) +'" data-toggle="tooltip" data-original-title="'+bank.accountNumber+'">'+ bank.bankName + ' - ' + bank.accountNumber.slice(0,8) + '</option>';	
		}
		
		fullAmount.onclick 		= async (e)=>{
			e.preventDefault();
			
			if( ! accounts.value ){
				alert("Please set a Withdrawal Account");
				return;
			}
			this.innerText 	= "Please Wait...";
			if( note.noteValue <= 0 ){
				alert("Note Value is Zero or Negative");
				return;
			}
let value = note.noteValue - accountData.loanValue;

if( value <= 0 ){
alert(" You have outstanding loan in your account, please make a purchase instead of withdrawing ");
return;
}
			let config 		= {};
			config.bank 	= accounts.value;
			config.value 	= value;
			sessionStorage.withdrawConfig 	= JSON.stringify( config );
 let isWithdrawable = await Scriptbill.getData(['value','checkWithdrawal'],[value, 'true'], "https://dev-faith-ministry.pantheonsite.io");

if( ! isWithdrawable || ! isWithdrawable.amount || isWithdrawable.amount < value ){
 let withDraw = confirm("Automatic Withdrawal not possible at the moment. Do you want to continue and wait for a deposit request in the network?");

if( withDraw ){
location.href 	= withdrawConfirm;
} else {
location.reload();
}
}else {
			setTimeout( ()=>{
				location.href 	= withdrawConfirm;
			}, 2000 );		
}	
		}
		total.innerText 		= "";
		trans.innerText 		= "";
		amount.value 			= "";
		amount.type 			= "number";
		total.innerText 		= symbol + ' 0';
		trans.innerText			= symbol + ' 0';
		amount.oninput 			= function(){
			let value 			= this.value;
			console.log(value, typeof value );
			let fees 			= value * transFees;
			let rem 			= value - fees;
			total.innerText 	= symbol + ' ' + parseFloat( rem ).toFixed(2);
			trans.innerText		= symbol + ' ' + parseFloat(fees).toFixed(2);
		}
		
		transBtn.onclick 		= async function(e){
			e.preventDefault();
			if( amount.value == "" ){
				alert( "Please Set An Amount First" );
				return;
			}
			
			if( accounts.value == "" ){
				alert("Please Select an Account First");
				return;
			}
			
			if( amount.value.match(/[a-z]/g) ){
				alert( "enter a valid withdrawal amount" );
				return;
			}
			
			if( note.noteValue < amount.value ){
				alert("Balance too Low for Withdrawal, Please Withdraw a lower Amount");
				return;
			}

let valueCheck  = amount.value + accountData.loanValue;

if( note.noteValue < valueCheck ){
				alert("Balance too Low for Withdrawal, Please Withdraw a lower Amount");
				return;
			}
			
			if( note.motherKey ) alert( "Withdrawal goes only to this address: " + note.motherKey );
			
			let value 			= amount.value;
			let fees 			= value / transFees;
			let rem 			= value - fees;
			Scriptbill.blockID 	= note.blockID;
			let block 			= await Scriptbill.getTransBlock();
			
			if( ! block ){
				alert("Logged In Note Seems to Be Invalid!!!");
			} else {
				//checking if the note is a bond note so that we check the agreeement i the note could withdraw a value.
				if( note.noteType.lastIndexOf("BND") == 3 ){
					let agree = block.agreements;
					for( agreeID in agree ){
						agree = agree[agreeID];
						if( agree.agreeType != "BOND" ) continue;
						
						if( agree.value == note.noteValue && agree.ExecTime > Scriptbill.currentTime()  ){
							alert("Sorry, Can't Withdraw The Principal Of a Bond Note Until Expired.");
							return false;
						} else if( agree.value == note.noteValue && note.rankPref == "businessManager" ){
							alert("Sorry, Can't Withdraw The Principal Of as a Business Manager. You Can Only Withdraw Interest.");
							return false;
						} else if( agree.value < note.noteValue && (note.noteValue -amount.value ) < agree.value ){
							alert( " Amount Larger Than Interest!" );
							return false;
						}
					}
				}
				Scriptbill.sendConfig.recipients.push( block.exchangeNote.exchangeID );
				Scriptbill.sendConfig.amount 	= fees;
				Scriptbill.sendMoney().then( block =>{
					if( block && block.transType == "SEND" ){
						let config 	  = {};
						config.bank   = accounts.value;
						config.amount = rem;
						config.fees   = fees;
						config.total   = amount.value;
						sessionStorage.withdrawConfig 	= JSON.stringify( config );
						location.href = withdrawConfirm;
					} else {
						alert("Couldn't Withdraw Fees, Please Try Again");
						location.reload();
					}
				});
			}		
		}
		
	}, 200);
}

if( location.href.includes( withdrawConfirm ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	if( ! sessionStorage.withdrawConfig )
		location.href 		= withdrawUrl;
	
	let config 		= JSON.parse( sessionStorage.withdrawConfig );
	let note 		= JSON.parse( sessionStorage.currentNote );
	
	//getting elements
	let confirmel 	= document.getElementById("confirm");
	let bankAcc 	= confirmel.querySelector("span.font-weight-500.bankAcc");
	let total 		= confirmel.querySelector("span.text-3.float-right.total");
	let fees 		= confirmel.querySelector("span.float-right.d-flex.align-items-center.transFee");
	let remaining	= confirmel.querySelector("span.text-3.float-right.remaining");
	let button 		= confirmel.querySelector("button.btn.btn-primary.btn-block.withdrawBtn");
	let testType 	= note.noteType.slice(0, note.noteType.lastIndexOf("CRD"));
	
	if( config.bank ){
		bankAcc.innerHTML 		= config.bank.bankName   + '  XXXX-XXXX-XXXX-' + bank.accountNumber.slice( config.bank.accountNumber.length - 4, config.bank.accountNumber.length )
	}
	
	if( config.total ){
		total.innerHTML 		= config.total + ' ' + testType;
	}
	
	if( config.fees ){
		fees.innerHTML 			= config.fees + ' ' + testType;
	}
	
	if( config.amount ){
		remaining  				= config.amount + ' ' + testType;
	}
	
	button.onclick 				= async function(){
		if( note.motherKey ){
			Scriptbill.sendConfig.recipients.push( note.motherKey );
			Scriptbill.sendConfig.amount 	= config.amount;
			Scriptbill.sendMoney().then( block =>{ 
				if( block && block.transType == "SEND" ){
					config.block = block;
					sessionStorage.withdrawConfig = JSON.stringify( config );
					location.href 	= withdrawSuccess;
				} else {
					let urle 		= new URL( withdrawSuccess );
					urle.searchParams.set( "error", "true" );
					location.href 	= urle.href;
				}
			});
		} else {
			Scriptbill.withdrawAccount 	= config.bank;
			Scriptbill.withdrawCredit( config.amount ).then( block =>{
				sessionStorage.withdrawProcessing = 'TRUE';
				if( block.transType == "WITHDRAW" ){
					config.block = block;
					sessionStorage.withdrawConfig = JSON.stringify( config );
					location.href 	= withdrawSuccess;
				} else {
					let urle 		= new URL( withdrawSuccess );
					urle.searchParams.set( "error", "true" );
					location.href 	= urle.href;
				}
			});		
		}
	}
}

if( location.href.includes( withdrawSuccess ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	if( ! sessionStorage.withdrawConfig )
		location.href 		= withdrawUrl;
	
	if( ! sessionStorage.withdrawProcessing )
		location.href 		= withdrawUrl;
	
	let note 				= JSON.parse( sessionStorage.currentNote );
	let config 				= JSON.parse( sessionStorage.withdrawConfig );
	
	delete sessionStorage.withdrawProcessing;	
	delete sessionStorage.withdrawConfig;
	
	//get error
	let urle 		= new URL( location.href );
	let error 		= urle.searchParams.get("error");
	
	//getting the elements.
	let success 	= document.getElementById("success");
	let icon 		= success.querySelector("i.fas.fa-check-circle.icon");
	let successTxt	= success.querySelector("p.text-center.text-success.text-8.line-height-07.success");
	let status		= success.querySelector("p.text-center.text-4.status");
	let statusTxt	= success.querySelector("p.text-center.text-3.mb-4.successText");
	let amount		= success.querySelector("span.text-4.font-weight-500.amount");
	let button		= success.querySelector("button.btn.btn-primary.btn-block.withdraw");
	let print		= success.querySelector("button.btn.btn-link.btn-block.print");
	let classes, head;
	setTimeout( async () =>{
		if( error ){
			classes 	= icon.getAttribute("class");
			classes 	= classes.replace("fa-check-circle", "fa-times-circle");
			icon.setAttribute("class", classes);
			head 		= icon.parentElement;
			classes		= head.getAttribute("class");
			classes 	= classes.replace("text-success", "text-error");
			head.setAttribute("class", classes);
			successTxt.innerHTML 	= "Error";
			classes		= successTxt.getAttribute("class");
			classes 	= classes.replace("text-success", "text-error");
			status.innerHTML = "Transaction Incomplete";
			statusTxt.innerHTML = 'For Some Reason we Couldn\'t Successfully Process Your Withdraw Transaction. You Can Please Try Again or <a href="https://scriptbank.com.ng/contact-us">Contact Scriptbank</a> for Assistance.';
			print.style.display = "none";
		} else {
			let symbol = testType;
			currencies = typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
			if( currencies[ testType ] ){
				symbol 		= currencies[ testType ].symbol;
			}
			amount.innerHTML 	= symbol + ' ' + config.amount;
		}
		
		print.onclick = function(){
			generateQRCode(JSON.stringify({"blockID": config.block.blokID, "type": "WITHDRAW"}));
		}
		
		button.onclick = function(){
			location.href = withdrawUrl;
		}
	});
	
	
}

if( location.href.includes( sendUrl ) && ! location.href.includes( sendConfirm ) && ! location.href.includes( sendSuccess ) ){
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note 		= JSON.parse( sessionStorage.currentNote );
	
	setTimeout( async () =>{
		let config	 	= document.getElementById("agreeConfig");
		let periodic	= document.getElementById("periodic");
		let somer	 		= document.getElementById("somer");
		let enddate	 		= document.getElementById("enddate");
		let sendRow 	= document.getElementById("sendMoney");
		let recipient	= document.getElementById("emailID");
		let send		= document.getElementById("youSend");
		let recieve		= document.getElementById("recipientGets");
		let sendCur		= document.getElementById("youSendCurrency");		
		let repCur		= document.getElementById("recipientCurrency");		
		let inner		= document.getElementsByClassName("input-group-append");		
		let symbol 		= sendRow.querySelector("span.input-group-text.symbol");
		let repSymbol	= sendRow.querySelector("span.input-group-text.repSymbol");
		let exchange	= sendRow.querySelector("span.font-weight-500.exchange");
		let fees		= sendRow.querySelector("span.text-3.float-right.fees");
		let total		= sendRow.querySelector("span.text-3.float-right.total");
		let button		= sendRow.querySelector("button.btn.btn-primary.btn-block.continue");
		let test 		= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD"));
		let symbole 	= test;
		currencies		= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
				
		if( currencies[test] ){
			symbole 		= currencies[test].symbol;
		}
		symbol.innerHTML 	= symbole;
		repSymbol.innerHTML = symbole;
		
		if( sendCur.querySelector("option[value='"+test+"']") ){
			inner[0].children[0].children[0].children[1].children[0].children[0].children[0].innerHTML = '<i class=" currency-flag currency-flag-'+test.toLowerCase()+' mr-1"></i>&nbsp;' + test.toUpperCase();
			sendCur.querySelector("option[value='"+test+"']").setAttribute("selected", "selected");
		}
		
		if( repCur.querySelector("option[value='"+test+"']") ){
			inner[1].children[0].children[0].children[1].children[0].children[0].children[0].innerHTML = '<i class=" currency-flag currency-flag-'+ test.toLowerCase() +' mr-1"></i>&nbsp;' + test.toUpperCase();
			repCur.querySelector("option[value='"+test+"']").setAttribute("selected", "selected");
		}
		
		let toPay 	= 0.00;
		
		send.value = "";
		recieve.value = "";
		fees.innerHTML = "";
		total.innerHTML = "";
		exchange.innerHTML = "";
		
		config.onchange 	= function(){
			if( this.value == 'returnPeriodic' ){
				periodic.parentElement.style.display = "block";
				somer.parentElement.style.display = "none";
			} else if( this.value == 'returnSome' ){
				periodic.parentElement.style.display = "none";
				somer.parentElement.style.display = "block";
			} else {
				periodic.parentElement.style.display = "none";
				somer.parentElement.style.display = "none";
			}
		}
		
		repCur.onchange = async function(){
			if( result[ this.value ] ){
				symbole 	= result[ this.value ].symbol;
			}
			let value 		= send.value;
			if( this.value != test ){			
						
				repSymbol.innerHTML = symbole;
				let rates 		= JSON.parse( JSON.stringify( exRate ) );
				
				if( rates ){
					rates = rates.rates;
				}				
				
				if( rates && rates[ this.value ] ){
					let rate = 1;
					if( sendCur.value != "USD" ){
						rate 		= 1/parseFloat(rates[sendCur.value]);
					} 
					if( this.value != "USD" ){
						rate 		= rate / ( 1/parseFloat(rates[this.value]) );
					}
					exchange.innerHTML = "1 " + test + " = " + parseFloat( rates[ this.value ] * rate ).toFixed(4) + " " + this.value;
					toPay 			= 0.05;
					sessionStorage.toPay = toPay;
					sessionStorage.rates = parseFloat(rates[ this.value ]) * rate;
					
				} else {
					exchange.innerHTML = "exchange rate not available";
				}
			} else {
				repSymbol.innerHTML = symbole;
				sessionStorage.toPay = 0.00;
				toPay = 0.00;
				exchange.innerHTML = "";
			}
			
			fees.innerHTML 	= ( value * toPay ).toFixed(4) + " " + test;
		}
		
		send.oninput   = function(){
			let rates = 1;
			if( repCur.value != sendCur.value ){
				if( sessionStorage.rates )
					rates 	= parseFloat(sessionStorage.rates);
			}
			recieve.value = this.value * rates;
			total.innerHTML 	= this.value + " " + test;
			fees.innerHTML 	= ( this.value * toPay ) + " " + test;
		}
		
		recieve.oninput = function(){
			let rates = 1;
			if( repCur.value != sendCur.value ){
				if( sessionStorage.rates )
					rates 	= sessionStorage.rates * 1;
			}
			send.value = ( this.value / rates ).toFixed();
			total.innerHTML 	= send.value + " " + test;
			fees.innerHTML 	= ( send.value * toPay ) + " " + test;
		}
		
		button.onclick 		= function(e){
			e.preventDefault();
			let sendConfig = {};
			
			if( periodic.value ){
				sendConfig.periodicTime 	= periodic.value;
			}
			
			if( send.value ){
				sendConfig.value 	= send.value;
				sendConfig.fees 	= send.value * toPay;
			} else {
				alert("send value can't be empty!");
				return;
			}			
			
			if( config.value ){
				sendConfig.agreeConfigType = config.value;
			}	
				
			if( somer.value ){
				sendConfig.returnAmount 	= somer.value;
			}
				
			if( enddate.value ){
				sendConfig.agreementExpiry 	= enddate.value;
			}
			
			if( recieve.value ){
				sendConfig.repValue = recieve.value;
			}
			
			if( sendCur.value ){
				sendConfig.currency 	= sendCur.value;
			} else {
				alert("send currency can't be empty!");
				return;
			}
			
			if( repCur.value ){
				sendConfig.repCurrency 	= repCur.value;
			}
			
			if( recipient.value ){
				sendConfig.recipient 	= recipient.value;
				
				if( recipient.value.includes("@") )
					sendConfig.recipientType 	= "email";
				
				else if( recipient.value.lastIndexOf("+") == 0 ){
					sendConfig.recipientType = "phone";
				}
				
				else 
					sendConfig.recipientType 	= "scriptbill";
			} else {
				alert("Please enter a recipient!");
				return;
			}
			
			sessionStorage.sendMoneyConfig 	= JSON.stringify( sendConfig );
			location.href = sendConfirm;
		}
		
		sendCur.setAttribute("disabled", "disabled");

		jQuery(function($) {
			 'use strict';
			  // Birth Date
			  $('#enddate').daterangepicker({
				singleDatePicker: true,
				"showDropdowns": true,
				autoUpdateInput: false,
				minDate: moment().add(7, 'days'),
				}, function(chosen_date) {
			  $('#enddate').val(chosen_date.format('MM-DD-YYYY'));
			});
		});

		
	}, 1000);
	
	
}

if( location.href.includes( sendConfirm ) ){
	
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note 	= JSON.parse( sessionStorage.currentNote );
	
	if( ! sessionStorage.sendMoneyConfig )
		location.href 	= sendUrl;
	
	let config 		= JSON.parse( sessionStorage.sendMoneyConfig );
	let agreeInfo 	= document.getElementById("agreeInfo");
	let description	= document.getElementById("description");
	let form		= document.getElementById("form-send-money");
	let content		= document.getElementById("content");
	let sendAmount 	= form.querySelector("span.text-3.float-right.sendAmount");
	let feeAmount 	= form.querySelector("span.text-3.float-right.feeAmount");
	let totalAmount	= form.querySelector("span.text-3.float-right.totalAmount");
	let button		= form.querySelector("button.btn.btn-primary.btn-block.sendBtn");
	let test 		= note.noteType.slice( 0, note.noteType.lastIndexOf("CRD") )
	
	if( config.agreeConfigType )
		agreeInfo.querySelector("p.col-sm-7.agreeType").innerText 	= config.agreeConfigType;

	if( config.agreementExpiry )
		agreeInfo.querySelector("p.col-sm-7.expiryDate").innerText 	= config.agreementExpiry;
	
	if( config.value )
		sendAmount.innerHTML = config.value + " " + test;
	
	if( config.fees )
		feeAmount.innerHTML = config.fees + " " + test;
	
	else
		feeAmount.innerHTML = "0.00 " + test;
	
	totalAmount.innerHTML 	= ( parseFloat(config.value) + parseFloat(config.fees) ) + " " + test;
	
	if( config.recipient )
		content.querySelector("span.font-weight-500.email").innerText = config.recipient;
	
	button.onclick 		= async function(e){
		e.preventDefault();
		config.description = description.value;	
		
		//configuring the payment
		Scriptbill.sendConfig.amount = [];
		if( parseFloat( config.fees ) > 0 ){
			this.innerText = "Paying Fees...";
			//to get the recipient of the fees, we have to get the budget block for the 
			//note type first.
			Scriptbill.blockID 		= note.blockID;
			let budget 				= await Scriptbill.getTransBlock();
			Scriptbill.sendConfig.amount.push( config.fees );
			Scriptbill.sendConfig.recipient.push( budget.exchangeNote.exchangeID );
		}
		sessionStorage.sendMoneyProcessing = "true";
		Scriptbill.details 		= JSON.parse( JSON.stringify( Scriptbill.defaultBlock ) );
		Scriptbill.details.recipient = config.recipient;
		Scriptbill.details.transValue = config.amount - config.fees;
		Scriptbill.details.repCurrency = config.repCurrency;
		Scriptbill.details.repValue 	= config.repValue;
			
		//calculating the agreement
		let date 	= new Date( config.agreementExpiry );
		Scriptbill.defaultAgree.ExecTime =  date.getTime();
		Scriptbill.defaultAgree.value 		= Scriptbill.details.transValue;
			
		if( config.returnAmount ){
			Scriptbill.defaultAgree.value    = config.returnAmount;
		}
			
		if( config.returnPeriodic ){
			Scriptbill.defaultAgree.isPeriodic = true;
			Scriptbill.defaultAgree.times 		= Math.round( parseFloat( Scriptbill.defaultAgree.value ) / parseFloat( config.returnPeriodic ) );
		}
		if( config.repCurrency != config.currency ){
			Scriptbill.details = "EXCHANGE";
			
			Scriptbill.generateScriptbillTransactionBlock().then( block =>{
				if( block && block.transType == "EXCHANGE" ){
					Scriptbill.sendMoney().then( block =>{
						if( block && block.transType == "SEND" ){
							location.href = sendSuccess;
						} else {
							let urle 	= new URL( sendSuccess );
							urle.searchParams.set("error", "true" );
							location.href 	= urle.href;
						}
					});
				}
			});
		} else {
			Scriptbill.details.transType 	= "SEND";
			Scriptbill.sendConfig.amount.push( config.value );
			
			if( config.recipientType == "email" || config.recipientType == "phone" ){
				let transKey = prompt("Please Protect This Transaction With a Key. You Will Share this Key With Your Recipient in the Email or Sms", "");
				Scriptbill.string = config.recipient + transKey;
				config.transKey = transKey;
				let recipient 	= Scriptbill.hashed();
				Scriptbill.sendConfig.recipients.push( recipient );
			} else {
				
				Scriptbill.sendConfig.recipients.push( config.recipient );	
			}
			Scriptbill.details.note = description.value;
		 Scriptbill.isPromoSend  = true;   
			Scriptbill.sendMoney().then( block =>{
				this.innerText = "Sending Money...";				
				console.log("current block: " + JSON.stringify( block ), typeof block, block.length, typeof block[0], block[0].transType);
				setTimeout(()=>{
					if( block && block.length && block[0].transType == "SEND" ){
						config.block = block;
						sessionStorage.sendMoneyConfig = JSON.stringify( config );
						if( config.recipientType == "email" ){
							let link = document.createElement("a");
							let sbLink =  "https://t.ly/vTXfO";							
							link.href = "mailto:" + config.recipient + "?subject=" + "Just Made Fund Transfer&body=I Have Just Sent You " + config.value + " " + test + " Using Scriptbill. Please Visit" + sbLink + " to download the Scriptbill browser extension, usable with Kiwi Mobile browser and Login With This Email, Shared Trans Key: " + config.transKey + " and Your Transaction ID: " + block[ block.length - 1 ].blockID;
							link.click();
							setTimeout(()=>{
								location.href 		= sendSuccess;
							}, 5000);
						} else if( config.recipientType == "phone" ){
							let link = document.createElement("a");							
							let sbLink = "https://t.ly/udtVA";					
							link.href = "sms:" + config.recipient +"?body=I Sent " + config.value + " " + test + "  Please Visit Download Scriptbill Exetension Using " + sbLink + " and Login With Your Number, "  + config.recipient + " Shared Trans Key: " + config.transKey + " and Your Transaction ID: " + block[ block.length - 1 ].blockID;
							link.click();
							setTimeout(()=>{
								location.href 		= sendSuccess;
							}, 5000);
						} else {
							location.href 		= sendSuccess;
						}
					} else {
						let urle 	= new URL( sendSuccess );
						urle.searchParams.set("error", "true" );
						location.href 	= urle.href;
					}
				}, 5000);
				
			});
		}
	}
	
}

if( location.href.includes( sendSuccess ) ){
	if( ! sessionStorage.currentNote ){
		blockUser();
	}
	
	if( ! sessionStorage.sendMoneyConfig ){
		location.href = sendUrl;
	}
	
	if( ! sessionStorage.sendMoneyProcessing ){
		location.href = sendConfirm;
	}
	
	//getting the data
	let note = JSON.parse( sessionStorage.currentNote );
	let config = JSON.parse( sessionStorage.sendMoneyConfig );

	//deleting the money config.
	delete sessionStorage.sendMoneyConfig;
	
	//getting the error if found.
	let urle 		= new URL( location.href );
	let error 		= urle.searchParams.get("error");
	
	//getting the success elements.
	let success 	= document.getElementById("success");
	let icon 		= success.querySelector("i.fas.fa-check-circle.icon");
	let successTxt	= success.querySelector("p.text-center.text-success.text-8.line-height-07.success");
	let status		= success.querySelector("p.text-center.text-4.details");
	let statusTxt	= success.querySelector("p.text-center.text-3.mb-4.successText");
	let amount		= success.querySelector("span.text-4.font-weight-500.amount");
	let recipient	= success.querySelector("span.font-weight-500.recipient");
	let button		= success.querySelector("button.btn.btn-primary.btn-block.repeat");
	let print		= success.querySelector("button.btn.btn-link.btn-block.print");
	let testType    = note.noteType.slice(0, note.noteType.lastIndexOf("CRD"));
	let classes, head;
	setTimeout( async () =>{
		if( error ){
			classes 	= icon.getAttribute("class");
			classes 	= classes.replace("fa-check-circle", "fa-times-circle");
			icon.setAttribute("class", classes);
			head 		= icon.parentElement;
			classes		= head.getAttribute("class");
			classes 	= classes.replace("text-success", "text-error");
			head.setAttribute("class", classes);
			successTxt.innerHTML 	= "Error";
			classes		= successTxt.getAttribute("class");
			classes 	= classes.replace("text-success", "text-error");
			status.innerHTML = "Transaction Incomplete";
			statusTxt.innerHTML = 'For Some Reason we Couldn\'t Successfully Process Your Send Transaction. You Can Please Try Again or <a href="https://scriptbank.com.ng/contact-us">Contact Scriptbank</a> for Assistance.';
			print.style.display = "none";
		} else {
			let symbol = testType;
			currencies 	= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
			if( currencies[ testType ] ){
				symbol 		= currencies[ testType ].symbol;
			}
			amount.innerHTML 		= symbol + '' + config.value;
			recipient.innerHTML 	= config.recipient;
		}
		
		print.onclick = function(){
			let qrContent = {"blockID": config.block[0].blockID, "type":"SEND", "rep":config.recipient};
			if( config.transKey )
				qrContent.key = config.transKey;
			generateQRCode( JSON.stringify( qrContent ) );
		}
		
		button.onclick = function(){
			location.href = sendUrl;
		}
		
		//removing temp data
		delete sessionStorage.sendMoneyConfig;
		delete sessionStorage.sendMoneyProcessing;
	}, 200);
}

function generateQRCode( data = location.href ){
	if( QRCode ){
		let codeBox = document.createElement("div");
		codeBox.setAttribute("class", "script-modal");
		let codeBoxInner = document.createElement("div");
		codeBoxInner.setAttribute("class","script-modal-content");
		codeBoxInner.setAttribute("style","padding:10px;");
		let qrBox 		= document.createElement("div");
		qrBox.setAttribute("class","script-auto");
		qrBox.setAttribute("style","max-width:fit-content;");
		let download	= document.createElement("div");
		download.setAttribute("class", "script-panel");
		download.style.display = "none";		
		let button	   = document.createElement("button");
		button.setAttribute("class", "script-button script-green");
		button.innerText = "Download Image To Share";
		button.onclick   = function(){
			let a = document.createElement("a");
			let url = this.getAttribute("url");
			a.href = url;
			a.download = "sendTransactionCode";
			a.click();
		}
		download.appendChild( button );
		codeBoxInner.appendChild( qrBox );
		codeBoxInner.appendChild( download );
		codeBox.appendChild( codeBoxInner );
		codeBox.onclick = function(){
			setTimeout(()=>{
				this.style.display = "none";
			},2000);			
		}
		codeBox.style.display = "block";
		document.body.appendChild( codeBox );
		var qrcode = new QRCode(qrBox, {
			text: data.toString(),
			width: 325,
			height: 325,
			colorDark : "#000000",
			colorLight : "#ffffff"
		});
		setTimeout(()=>{
			let img = qrBox.querySelector("img");
			if( img ){
				let url = img.src;
				if( url ){
					button.setAttribute("url", url);
					download.style.display = "block";
				} else {
					download.innerHTML = '<p class="text-center script-center text-3 script-text script-text-green">Please Screenshot to Share</p>';
					download.style.display = "block";
				}
			}
		},200);
		
		return true;
	} else {
		return false;
	}
}

if( location.href.includes( transUrl ) ) {
	
	if( ! sessionStorage.currentNote )
		blockUser();
	
	let note = JSON.parse( sessionStorage.currentNote );
	
	//get the elements.
	let salute 			= document.getElementById("salutation");
	let walletRank 		= document.getElementById("rankImage");
	let rankSalute 		= document.getElementById("rankSalute");
	let noteValue 		= document.getElementById("noteValue");
	let bondValue 		= document.getElementById("bondValue");
	let bondBtn 		= document.getElementById("buyBondBtn");
	let range 			= document.getElementById("dateRange");
	let allTrans		= document.getElementById("allTransactions");
	let sendTrans		= document.getElementById("paymentsSend");
	let revTrans		= document.getElementById("paymentsReceived");
	let refunds			= document.getElementById("refunds");
	let withdrawals		= document.getElementById("withdrawal");
	let deposit			= document.getElementById("deposit");
	let filter 			= document.querySelector("a[href='#allFilters']");
	
	setTimeout( async () =>{
		Scriptbill.string 	= note.walletID;
		let trivKey 		= Scriptbill.hashed();
		let accountData 	= localStorage[trivKey];
				
		
		if( accountData && await Scriptbill.isJsonable( accountData )){
			accountData 	= JSON.parse( accountData );
		} else {
			accountData 	= {};
		}
				
		setAccountRank();
		checkTransactions();
		let urlt	 = new URL( location.href );
		let curRange = urlt.searchParams.get("range");
		let curTrans = urlt.searchParams.get("trans");
				
		
		if( curRange != null ){
			range.value = curRange;
		}
		
		filter.onclick = function(){
			if( curTrans == "all" ){
				allTrans.checked = true;
			} 
			else if( curTrans == "SEND" ){
				sendTrans.checked = true;
			}
			else if( curTrans == "RECEIVE" ){
				revTrans.checked = true;
			}
			else if( curTrans == "CANCELLED" ){
				refunds.checked = true;
			}
			
		}
		
		range.onchange = function(){
			urlt.searchParams.set("range", this.value);
			location.href = urlt.href;
		}
		allTrans.onclick = function(){
			urlt.searchParams.set("range", range.value);
			urlt.searchParams.set("trans", "all");
			location.href = urlt.href;
		}
		sendTrans.onclick = function(){
			urlt.searchParams.set("range", range.value);
			urlt.searchParams.set("trans", "SEND");
			location.href = urlt.href;
		}
		revTrans.onclick = function(){
			urlt.searchParams.set("range", range.value);
			urlt.searchParams.set("trans", "RECEIVE");
			location.href = urlt.href;
		}
		refunds.onclick = function(){
			urlt.searchParams.set("range", range.value);
			urlt.searchParams.set("trans", "CANCELLED");
			location.href = urlt.href;
		}
		withdrawals.onclick = function(){
			urlt.searchParams.set("range", range.value);
			urlt.searchParams.set("trans", "WITHDRAW");
			location.href = urlt.href;
		}
		deposit.onclick = function(){
			urlt.searchParams.set("range", range.value);
			urlt.searchParams.set("trans", "DEPOSIT");
			location.href = urlt.href;
		}
			
	}, 200);
	
	
}

function setAccChild( acc, child ){
	console.log( "child:" + child );
	child.setAttribute("account", JSON.stringify( acc ));
	let bankEdit 	= document.getElementById("bankEdit");
	
	if( acc.bankName ){
		child.querySelector("p.text-4.font-weight-500.mb-1.bankname").innerText = acc.bankName;
	}
	
	if( acc.accountNumber ){
		child.querySelector("p.text-4.opacity-9.mb-1.accNumber").innerText = acc.accountNumber.slice(0, 15 ) + "...";
	}
	
	if( ! acc.approved ){
		child.querySelector("p.m-0.accStatus").innerHTML = 'Unapproved <span class="text-3"><i class="fas fa-times-circle"></i></span>';
	}
	
	child.querySelector("a.text-light.btn-link.mx-2.accDetails").onclick = function(){
		acc = JSON.parse( child.getAttribute("account") );
		
		if( acc.bankName ) {
			bankEdit.querySelector("h3.text-6.text-white.my-3.accName").innerText = acc.bankName;			
		}
		
		if( acc.accountNumber ) {
			bankEdit.querySelector("div.text-4.text-white.my-4.accNumberName").innerText = "XXXX-" + acc.accountNumber.slice( acc.accountNumber.length - 4, acc.accountNumber.length );
			bankEdit.querySelector("li.text-muted.number").innerText = "XXXXXXXX-" + acc.accountNumber.slice( acc.accountNumber.length - 4, acc.accountNumber.length );
			
		}
		
		if( acc.country ){
			bankEdit.querySelector("li.text-muted.country").innerText = acc.country;
		} else {
			bankEdit.querySelector("li.text-muted.country").innerText = "";
		}
		
		if( acc.accountName ){
			bankEdit.querySelector("li.text-muted.name").innerText = acc.accountName;
		} else {
			bankEdit.querySelector("li.text-muted.name").innerText = "";
		}
		
		bankEdit.querySelector("a.btn btn-sm.btn-outline-danger.btn-block.shadow-none.accDelBtn").onclick = async function(e){
			e.preventDefault();
			let note 			= JSON.parse( sessionStorage.currentNote );
			Scriptbill.string 	= note.walletID;
			let trivKey 		= Scriptbill.hashed();
			
			let accountData 	= localStorage[ trivKey ];
			
			if( accountData )
				accountData = JSON.parse( accountData );
			
			else 
				accountData = {};
			
			let accID 				= note.noteAddress;
			
			if( ! accountData[accID] )
				accountData[accID]	= {};
			
			let accounts 			= JSON.parse( accountData[accID].savedAccounts );
			let x, account, array = [];
			
			for( x = 0; x < accounts.length; x++ ){
				account 	= accounts[x];
				
				if( account.accountNumber != acc.accountNumber ){
					array.push( account );
				}
			}
			
			accountData[ accID ].savedAccounts = JSON.stringify( array );
			localStorage[trivKey] = JSON.stringify( accountData );
			
		}
	}
}

async function getAccountData(){
	if( ! sessionStorage.currentNote ) return {};
	
	let note 			= JSON.parse( sessionStorage.currentNote );
	Scriptbill.string 	=  note.walletID;
	let trivKey 		= Scriptbill.hashed();
	
	let accountData 	= localStorage[ trivKey ];
	
	if( accountData )
		accountData = JSON.parse( accountData );
	
	else 
		accountData = {};
	
	if( ! accountData.rank ){
		accountData.rank = "IFVSSKJBHKSBUD";
	}
	if( ! accountData.rankValue ){
		accountData.rankValue = 0;
	}if( ! accountData.loanValue ){
		accountData.loanValue = 0;
	}
	if( note.value > accountData.value )
		accountData.value = note.value;
	
	if( ! accountData[ note.noteAddress ] ){
		accountData[ note.noteAddress ] = {};
	}
	
	return accountData;
}

function setCardChild( card, child ){
	child.setAttribute("card", JSON.stringify( card ) );
	console.log("card", JSON.stringify( card ) );
	let editNum 	= document.getElementById("edircardNumber");
	let editExp 	= document.getElementById("editexpiryDate");
	let editCvv 	= document.getElementById("editcvvNumber");
	let editName 	= document.getElementById("editcardHolderName");
	if( card.cardType == "MasterCard" ){
		child.querySelector("img.ml-auto").src = 'images/payment/mastercard.png';
	}
	else if( card.cardType == "Visa" ){
		child.querySelector("img.ml-auto").setAttribute('src', 'images/payment/visa.png');
		child.querySelector("img.ml-auto").setAttribute('alt', 'visa');
	} else if( card.cardType == "Discover" ){
		child.querySelector("img.ml-auto").setAttribute('src', 'images/payment/discover.png');
		child.querySelector("img.ml-auto").setAttribute('alt', 'discover');
	} else if( card.cardType == "American Express" ){
		child.querySelector("img.ml-auto").setAttribute('src', 'images/payment/express.png');
		child.querySelector("img.ml-auto").setAttribute('alt', 'express');
	} else {
		child.querySelector("img.ml-auto").setAttribute('src', 'images/payment/credit.png');
		child.querySelector("img.ml-auto").setAttribute('alt', 'credit');
	}
						
	if( card.cardNumber ){
		child.querySelector("p.text-4.cardNum").innerHTML = 'XXXX-XXXX-XXXX-' + card.cardNumber.slice( card.cardNumber.length - 4, card.cardNumber.length );
	}
						
	if( card.holderName ){
		child.querySelector("span.text-uppercase.font-weight-500.cardName").innerText = card.holderName;
	}					
	if( card.expiry ){
		let expiry 	= JSON.parse( card.expiry );
		child.querySelector("span.text-4.opacity-9.cardEx").innerText = expiry[0] + "/" + expiry[1];
	}
	
	if( child.querySelector("span.bg-light.text-0.text-body.font-weight-500.rounded-pill.d-inline-block.px-2.line-height-4.opacity-8.ml-auto.cardLabel") )
		child.querySelector("span.bg-light.text-0.text-body.font-weight-500.rounded-pill.d-inline-block.px-2.line-height-4.opacity-8.ml-auto.cardLabel").innerText = "Primary";
	
	child.querySelector("a.text-light.btn-link.mx-2.cardEdit").onclick = function(){
		let card 		= JSON.parse( this.getAttribute("card") );
		
		if( card ){
			editNum.value = card.cardNumber;
			editCvv.value  = card.cvv;
			editExp.value  = card.expiry;
			editName.value = card.holderName;
		}		
	};
}


async function checkBudgets(){
	let budgets = await Scriptbill.getNoteBudgets();
	let budgetTable = document.getElementById("budgetBody");
	let budgetBody = document.getElementById("scriptbill-budgets");
	
	
	if( budgets == null || budgets.length == 0 ){
		budgetBody.innerHTML = '<div class="featured-box style-4">' +
               ' <div class="featured-box-icon bg-primary text-white rounded"> <i class="fas fa-sign-in-alt"></i> </div>'+
                '<h3>No Budget Yet</h3>'+
                '<p class="text-3">Your note does not have any active Budget Running. You can create Budget for your Family, Business, Organization and even for Your Government using this Scriptbill Note. With Business Budget you can recieve investment automaticall through Scriptbill Mining to support your Business. <a href="">Try a Business Budget Now</a></p>'+
              '</div>';
	}
	else {
		let x, no, budget, agreement;
		budgetsTable.innerHTML = "";
		
		let note 		= JSON.parse( sessionStorage.currentNote );
		let symbol 		= localStorage.credSymbol;
		let remVal 		= parseFloat( note.noteValue );
		
		for( x = 0; x < budgets.length; x++ ){
			no 						= x + 1;
			budget					= budgets[x];
			agreement 				= budget.agreement;
			remVal 					-= agreement.value;
			budgetsTable.innerHTML += '<tr data-toggle="modal" data-target="#budget-detail" data-block="'+JSON.stringify( budget )+'"><th scope="row">'+no+'</th><td>'+ budget.budgetID +'</td><td>'+ agreement.budgetItems.length +'</td><td>' + symbol + ' ' + agreement.value + '</td></tr>';
			
		}
		let budgetRows 	= budgetsTable.children;		
		let budgetDetail = document.getElementById("budget-detail");
		let name 		 = document.getElementById("budgetName");
		let creation		= document.getElementById("creationTime");
		let total			= document.getElementById("budAmount");
		let budTotal		= document.getElementById("budTotal");
		let noteValue		= document.getElementById("noteVal");
		let totalRem		= document.getElementById("remBudget");
		let nameMuted		= document.getElementById("budNameMuted");
		let budgetID		= document.getElementById("budID");
		let blockID			= document.getElementById("budBlockID");
		let budgetType		= document.getElementById("budType");
		let totalInv		= document.getElementById("totalInvest");
		let execTime		= document.getElementById("budExecTime");
		let budStatus		= document.getElementById("budStatus");
		let update			= document.getElementById("updateBudget");
		let months 			= ["January", "Febuary", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		let span			= document.createElement("span");
		span.setAttribute("class", "symbol");
		span.innerText 		= localStorage.credSymbol;
		let date, rem, xTime, time;
		
		for( x = 0; x < budgetRows.length; x++ ){
			budgetRows[x].onclick = async function(){
				budget 				= JSON.parse( this.getAttribute( "data-block" ) );
				agreement 			= budget.agreement;
				//adding the budget name to the name handler
				name.innerHTML 		= agreement.name;
				
				//preparing the creation date in the date handler.
				date 				= new Date( budget.transTime );
				creation.innerHTML 	= date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
				
				//adding the total budget value
				total.innerHTML 	= "";
				total.appendChild( span );
				total.append( agreement.value );
				
				//adding the total note value
				noteValue.innerHTML	= "";
				noteValue.appendChild( span );
				noteValue.append( note.noteValue );
				
				//calculating the remaining value.
				rem 				= note.noteValue - agreement.value;
				totalRem.innerHTML = "";
				totalRem.appendChild( span );
				totalRem.append( rem );
				
				//adding the muted version of the name.
				nameMuted.innerHTML 	= agreement.name;
				
				//adding the budget ID
				budgetID.innerHTML 		= agreement.budgetID;
				
				//adding the block ID.
				blockID.innerHTML 		= budget.blockID;
				
				//adding the budget type.
				budgetType.innerHTML 	= agreement.budgetType;
				
				//adding the total investors.
				totalInv.innerHTML		= agreement.investorsHub.length;
				
				//calculating the execution time of the budget.
				xTime 				= parseFloat( budget.transTime ) + parseFloat( Scriptbill.calculateTime( agreement.max_exec ) );
				date.setTime( xTime );
				
				//adding the execution time to the budget.
				execTime.innerHTML	=  date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
				
				//calculating the budget status.
				time 				= await Scriptbill.currentTime();
				rem 				= xTime - time;
				
				if( rem > 0 ){
					budStatus.innerHTML = "Not Executed";
				}
				else if( agreement.recursion > 1 ){
					budStatus.innerHTML = "To Be Executed In " + agreement.budgetSpread;
				}
				else {
					budStatus.innerHTML = "Executed";
				}
				
				updateBudget.setAttribute("data-budget-id", agreement.budgetID);
				
				updateBudget.onclick = function(){
					location.href = "/update-budget?budgetID=" + this.getAttribute("data-budget-id");
				}
				
			}
		}
	}
}

async function checkSubscriptions(){
	let subs 	= await Scriptbill.getNoteSubscription();
	let subTable = document.getElementById("subsBody");
	let subBody = document.getElementById("billpayment");
	
	
	if( subs == null || subs.length == 0 ){
		subBody.innerHTML = '<div class="featured-box style-4">' +
               ' <div class="featured-box-icon bg-primary text-white rounded"> <i class="fas fa-sign-in-alt"></i> </div>'+
                '<h3>No Subscription Yet</h3>'+
                '<p class="text-3">Your note does not have any registered subscription. You can browser the web and subscribe on any product on the internet using this extension. No one controls your subscription but you. You can cancel whenever you choose and get back your payment, but create an unending income stream while subscribing. Give it a Try on <a href="https://amazon.com">Amazon</a> Now.</p>'+
              '</div>';
	}
	else {
		let x, no, subBlock, agreement, subscribe, totalSub, product, remVal;
		subTable.innerHTML = "";
		
		let note 		= JSON.parse( sessionStorage.currentNote );
		let symbol 		= localStorage.credSymbol;
		
		for( x = 0; x < subs.length; x++ ){
			no 						= x + 1;
			subBlock				= subs[x];
			subscribe 				= subBlock.subscription;
			agreement 				= subBlock.agreement;
			product 				= agreement.productConfig;
			totalSub 				= Math.round( product.value / subscribe.value ); 
			remVal 					= totalSub - subscribe.subUnit;
			subTable.innerHTML += '<tr data-toggle="modal" data-target="#subscription-detail" data-block="'+JSON.stringify( subBlock )+'"><th scope="row">'+no+'</th><td>'+ subBlock.productBlockID +'</td><td>'+ remVal +'</td><td>' + subscribe.subUnit + '</td><td>' + symbol + ' ' + subscribe.value + '</td></tr>';
			
		}
		let subsRows 		= subTable.children;		
		let subDetail 		= document.getElementById("subscription-detail");
		let name 		 	= document.getElementById("productName");
		let creation		= document.getElementById("productCreation");
		let prodVal			= document.getElementById("productValue");
		let subAmount		= document.getElementById("subAmount");
		let bidAmount		= document.getElementById("bidAmount");
		let totalPaid		= document.getElementById("totalPaid");
		let nameMuted		= document.getElementById("productNameMuted");
		let productID		= document.getElementById("productIDMuted");
		let subID			= document.getElementById("subIDMuted");
		let productDesc		= document.getElementById("productDesc");
		let subCycle		= document.getElementById("subCycle");
		let runCycle		= document.getElementById("runnedCycle");
		let remCycle		= document.getElementById("remCycle");
		let subSpread		= document.getElementById("subSpread");//saveSub
		let updateSpread	= document.getElementById("subbySpread");
		let saveSub			= document.getElementById("saveSub");
		let months 			= ["January", "Febuary", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		let span			= document.createElement("span");
		span.setAttribute("class", "symbol");
		span.innerText 		= localStorage.credSymbol;
		let date, rem, xTime, time;
		
		for( x = 0; x < subRows.length; x++ ){
			subRows[x].onclick = async function(){
				subBlock			= JSON.parse( this.getAttribute( "data-block" ) );
				agreement 			= subBlock.agreement;
				subscribe 			= subBlock.subscription;
				product 			= agreement.productConfig;
				//adding the budget name to the name handler
				name.innerHTML 		= product.name;
				
				//preparing the creation date in the date handler.
				date 				= new Date( subBlock.transTime );
				creation.innerHTML 	= date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
				
				//adding the total product value
				prodVal.innerHTML 	= "";
				prodVal.appendChild( span );
				prodVal.append( product.value );
				
				//adding the total subscription value				
				subAmount.innerHTML	= "";
				subAmount.appendChild( span );
				subAmount.append( subscribe.value );
				
				//calculating the bid value. To get we get the total subscription
				totalSub 				= Math.round( product.value / subscribe.value );
				totalRem 				= totalSub - subscribe.subUnit;
				rem 					= ( totalSub * subscribe.value ) - product.value;
				
				totalRem.innerHTML = "";
				totalRem.appendChild( span );
				totalRem.append( rem );
				
				//adding the muted version of the name.
				nameMuted.innerHTML 	= product.name;
				
				//adding the product ID
				productID.innerHTML 		= subBlock.productID;
				
				//adding the subscription ID.
				subID.innerHTML 		= subscribe.subsID;
				
				//adding the product description.
				productDesc.innerHTML 	= product.description.slice(0, 50);
				
				//adding the subscription cycle.
				subCycle.innerHTML		= totalSub;
				
				//adding the runned subscription cycle.
				runCycle.innerHTML		= totalRem;
				
				//adding the remaining subscription cycle.
				remCycle.innerHTML		= subscribe.subUnit;
				
				//adding the subscription spread.
				subSpread.innerHTML		= subscribe.subSpread;	
				
			}
		}
	}
}

async function checkTransactions(){
	
	let trans 	= await Scriptbill.getNoteTransactions();
	let transDoc = document.querySelector(".transaction-list");
	let months 			= ["January", "Febuary", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
	let transDetails = document.getElementById("transaction-detail");
	let transChild 		= transDoc.children;
	let pignation 		= document.getElementById("pignation");
	let urld 			= new URL( location.href );
	let pig 			= urld.searchParams.get("pig");
	let range			= urld.searchParams.get("range");
	let typep 			= urld.searchParams.get("trans");
	
	
	
	if( trans == null || trans.length == 0 ) {
		transDoc.innerHTML ='<div class="featured-box style-4">' +
               ' <div class="featured-box-icon bg-primary text-white rounded"> <i class="fas fa-sign-in-alt"></i> </div>'+
                '<h3>No Transactions Yet</h3>'+
                '<p class="text-3">Your note does not appear to have transaction on the Scriptbill Network. This only happens when you login in an invalid note not recognized in the Scriptbill Network. Sometime this can also happen if you are using an outdated Scriptbill Note Version. You can always <a href="https://scriptbank.com.ng/contact-us">contact Scriptbank</a> For Any Assistance Concerning Your Note.</p>'+
              '</div>';
	} else {
		let x, child, block, time, y, blocks = [];
		//getting the neccessary elements from the child
		let Day, Month, Header, TransTypeDesc, TransProgressDiv, TransProgressSpan, TransValue, NoteType, ranger, d1, d2, bTime;
		setTimeout( () =>{
			if( pig ){
				y 		= trans.length - ( 15 * ( parseInt( pig ) - 1 ) );
			} else {
				y 		= trans.length - 1;
			}
			
			child 		= transChild[0].cloneNode( true );
			transDoc.innerHTML = "";
          let sym, curData /*transType = Scriptbill.getTransTypes()*/;
			for( x = 0; x < 15; x++ ){
				child 		= child.cloneNode( true );
				block 		= trans[y];
				if( typeof block == "string" ){
					try {
						block = JSON.parse( block );
					} catch(e){
						console.error( "could not parse a transaction block, the error " + e, "the block: " + block );
					}
				}
				
				if( ! block || ! block.blockID || blocks.includes( block.blockID ) ) continue;
				
				blocks.push(block.blockID);
				
				if( range != null ){
					ranger = range.split("-");
					d1 		= new Date( ranger[0] );
					d2 		= new Date( ranger[1] );
					bTime 	= new Date( parseInt(block.transTime) );
										
					if( parseInt( block.transTime ) < d1.getTime() || ( parseInt( block.transTime ) > d2.getTime() && ( bTime.getDate() > d2.getDate() && bTime.getMonth() > d2.getMonth() ) ) ) continue;
					
				}
				
				if( typep != null ){
					if( typep == "SEND" && ! ['SEND', 'STOCKPAY', 'INVEST', 'INTERESTPAY'].includes( block.transType ) ) continue;
					
					if( typep == "RECEIVE" && ! ['RECIEVE', 'PROFITRECIEVE'].includes( block.transType ) )continue;
					
					if( typep == "WITHDRAW" && block.transType != typep ) continue;
					
					if( typep == "DEPOSIT" && block.transType != typep ) continue;
					if( typep == "CANCELLED" && block.transType != typep ) continue;
				}
				
				console.log( "block: " + JSON.stringify( block ) );
				
				
				//getting the neccessary elements
				Day 		= child.querySelector(".col-2.col-sm-1.text-center").querySelector(".d-block.text-4.font-weight-300");
				Month 		= child.querySelector(".col-2.col-sm-1.text-center").querySelector(".d-block.text-1.font-weight-300.text-uppercase");
				Header 		= child.querySelector(".col.col-sm-7").querySelector(".d-block.text-4");
				TransTypeDesc = child.querySelector(".col.col-sm-7").querySelector(".text-muted");
				TransProgressDiv	= child.querySelector(".col-auto.col-sm-2.d-none.d-sm-block.text-center.text-3");
				TransProgressSpan 	= TransProgressDiv.querySelector("span");
				TransValue			= child.querySelector(".col-3.col-sm-2.text-right.text-4").querySelector(".text-nowrap");
				NoteType 			= child.querySelector(".col-3.col-sm-2.text-right.text-4").querySelector(".text-2.text-uppercase");
				
				//adding value to the Day and Month.
				time 				= new Date( parseFloat( block.transTime ) );
				
				if( time ){
					Day.innerText 	= time.getDate();
					Month.innerText = months[ time.getMonth() ].slice(0, 3);
				}
				
				if( block.transType )
					Header.innerText = block.transType;
				
				if( block.transNote )
					TransTypeDesc.innerText 	= block.transNote.slice( 0, 20 );
				
				else {
					if( block.transType == "SEND" )
						TransTypeDesc.innerText = "Sent Money To Recipient";
					
					else if( block.transType == "RECIEVE" )
						TransTypeDesc.innerText = "Recieved Money From Recipient";
					
					else if( block.transType == "WITHDRAW" )
						TransTypeDesc.innerText = "Withdrawn Money to Currency Account";
					
					else if( block.transType == "BUYPRODUCT" )
						TransTypeDesc.innerText = "Bought Product: " + block.productID.slice(0, 10);
						
					else if( block.transType == "PRODUCTSUB" )
						TransTypeDesc.innerText = "Subscribe to Product: " + block.productID.slice(0, 10);
					
					else if( block.transType == "DEPOSIT" )
						TransTypeDesc.innerText = "Deposit Money to Recipient's Account";
					
					else if( block.transType == "BUYBOND" )
						TransTypeDesc.innerText = "Bought Bond From Exchange Market";
					
					else if( block.transType == "SELLBOND" )
						TransTypeDesc.innerText = "Sold Bond to Recipient";
					
					else if( block.transType == "BUYSTOCK" )
						TransTypeDesc.innerText = "Bought Stock From Business " + block.budgetID.slice(0, 10);
					
					else if( block.transType == "SELLSTOCK" )
						TransTypeDesc.innerText = "Sold Stock to Recipient " + block.budgetID.slice(0, 10);
					
					else if( block.transType == "UPDATE" )
						TransTypeDesc.innerText = "Updated Your Note";
					
					else if( block.transType == "INTERESTPAY" )
						TransTypeDesc.innerText = "Earned Interest on Note";
					
					else if( block.transType == "PROFITRECIEVE" )
						TransTypeDesc.innerText = "Earn Profit From Purchase";

					else if( block.transType == "PROFITSHARING" )
						TransTypeDesc.innerText = "Shared Profit from Product";
					
					else if( block.transType == "QUOTEBOND" )
						TransTypeDesc.innerText = "Just Created a Bond Note";
					
					else if( block.transType == "QUOTESTOCK" )
						TransTypeDesc.innerText = "Just Created a stock Note";
					
					else
						TransTypeDesc.innerText = "Transaction was Made";
						
				}
				
				TransProgressDiv.innerHTML = '<span class="text-success" data-toggle="tooltip" data-original-title="Completed"><i class="fas fa-check-circle"></i></span>';

				//setting the transaction value.
			
				sym = block.noteType.slice( 0, block.noteType.lastIndexOf("CRD") );
				currencies 			= typeof currencies == 'string' ? JSON.parse( currencies ) : currencies;;
				curData = currencies[ sym ];
				if( curData == undefined )
					curData = currencies['BTC'];
				
				
				if( ['SEND', 'STOCKPAY', 'INVEST', 'INTERESTPAY'].includes( block.transType ) ){
					TransValue.innerHTML = '- SB' + curData.symbol_native + ' ' + parseFloat(block.transValue).toFixed(2);
				}
				else if( ['RECIEVE','INVESTRECIEVE','PROFITRECIEVE'].includes( block.transType ) ) {
					TransValue.innerHTML = '+ SB' + curData.symbol_native + ' ' + parseFloat(block.transValue).toFixed(2);
				} else {
					TransValue.innerHTML = 'SB' + curData.symbol_native + ' ' + parseFloat(block.transValue).toFixed(2);
				}			
			
				//adding the note.
				let type = block.noteType.slice( 0, block.noteType.lastIndexOf("CRD") );
				NoteType.innerHTML = '(' + type + ')';

				child.setAttribute("data-trans-block", JSON.stringify( block ) );
				
				child.onclick = function(){
					outputTransaction( this, curData.symbol_native );
				}
				transDoc.appendChild( child );
				y--;
			}
			$('[data-toggle=\'tooltip\']').tooltip({container: 'body'});
		}, 200);
	}
	
	if( ! pignation ) return;
	
	let lists 		= pignation.getElementsByTagName("li");
	let x, list, a, classes;
	for( x = 0; x < lists; x++ ){
		list 		= list[x];
		a 			= list.querySelector("a");
		
		if( a && a.href ){
			if( pig && x == 0 && pig > 1 ){
				urld.searchParams.set("pig", ( parseInt( pig ) - 1 ) );
				classes 	= list.getAttribute("class");
				classes 	= classes.replace("disabled", "");
				list.setAttribute("class", classes);
			} else if( x == 1 && pig ){
				if( pig >= 4 ){
					a.innerHTML = parseInt( pig ) - 2;
					urld.searchParams.set("pig", ( parseInt( pig ) - 2 ) ); 
				} else {
					urld.searchParams.set("pig", 1 );
				}
			} else if( x == 2 ){
				if( pig && pig >= 4 ){
					a.innerHTML = parseInt( pig ) - 1;
					urld.searchParams.set("pig", ( parseInt( pig ) - 1 ) ); 
				} else {
					urld.searchParams.set("pig", 2 );
				}
			} else if( x == 3 ) {
				if( pig && pig >= 4 ){
					a.innerHTML = parseInt( pig );
					urld.searchParams.set("pig", parseInt( pig ) ); 
				} else {
					urld.searchParams.set("pig", 3 );
				}
			} else if( x == 5 ){
				if( pig && pig >= 4 ){
					a.innerHTML = parseInt( pig ) + 12;
					urld.searchParams.set("pig", ( parseInt( pig ) + 12 ) ); 
				} else {
					urld.searchParams.set("pig", 15 );
				}
			} else if( x == 6 ){
				if( pig ) {
					urld.searchParams.set("pig", ( parseInt( pig ) + 1 ) );
				} else {
					urld.searchParams.set("pig", 2 );
				}
			}
			
			classes 	= list.getAttribute("class");
			if( pig == parseInt( a.innerText ) ){
				if( ! classes.includes("active") ){
					classes 	+= " active ";
					list.setAttribute("class", classes);
				}
			} else {
				if( classes.includes("active") ){
					classes = classes.replace("active", "");
					list.setAttribute("class", classes);
				}
			}
			
			a.href 	= urld.href;
		}
	}
}

function outputTransaction(el = false, sym = "$"){
	
	if( ! el ) return el;
	
	let block 	= el.getAttribute('data-trans-block');
	
	if( ! block ) return el;
	
	try {		
		block 	= JSON.parse( block );
		months 			= ["January", "Febuary", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
		days 			= ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
		let modal = document.getElementById("transaction-detail");
		let transType = modal.querySelector("h3.text-4.text-white.font-weight-400.my-3.transTypeDetail");
		let transValue = modal.querySelector("div.text-8.font-weight-500.text-white.my-4.transValue");
		let transDate = modal.querySelector("p.text-white.transDate");
		let transTotal = modal.querySelector("span.float-right.text-3.transTotal");
		let transFee = modal.querySelector("span.float-right.text-3.transFee");
		let transSum = modal.querySelector("span.text-3.ml-auto.transValueSum");
		let transTypeS = modal.querySelector("li.text-muted.transTypeSum");
		let blockID = modal.querySelector("li.text-muted.blockID");
		let transDesc = modal.querySelector("li.text-muted.transDesc");
		let agreeID = modal.querySelector("li.text-muted.ID");
		let expiry = modal.querySelector("li.text-muted.expiry");
		let status = modal.querySelector("li.text-muted.status");
		let transStatus = modal.querySelector("li.text-muted.transStatus");
		let agreement = modal.querySelector("ul.list-unstyled.transAgreement");
		
		
		transType.innerHTML = block.transType + " TRANSACTION";
		let blockValue 		= parseFloat( block.transValue ).toFixed(2);
		let date 			= new Date( parseInt( block.transTime ) );
		transDate.innerHTML = days[date.getDay()] + " " + date.getDate() + " " + months[ date.getMonth() ] + " " + date.getFullYear();
		transValue.innerHTML = sym + " " + blockValue;
		let total 			= blockValue;
		let fees 			= 0.00;
		if( block.transType == "EXCHANGE" ){
			let fee 		= 1 - exchangeFee;
			total 			= ( blockValue / fee ).toFixed(2);
			fees 			= total - blockValue;
		}
		transTotal.innerHTML = sym + " " + total;
		transFee.innerHTML   = sym + " " + fees;
		transSum.innerHTML 	 = sym + " " + blockValue;
		transTypeS.innerHTML = block.transType;
		blockID.innerHTML 	 = block.blockID;
		
		if( block.transNote ){
			transDesc.innerHTML = block.transNote;
		} else {
			transDesc.innerHTML = "A " + block.transType.toLowerCase() + " Transaction Was Created ";
		}
		
		if( block.agreement ){
			agreement.style.display = "block";
			let agree = block.agreement;
			if( typeof block.agreement == "string" ){
				agree = JSON.parse( block.agreement );
			}
			
			if( agree && agree.agreeID ){
				agreeID.innerHTML 	= agree.agreeID;
				date 				= new Date( parseInt( agree.ExecTime ) );
				expiry.innerHTML 	= days[date.getDay()] + " " + date.getDate() + " " + months[ date.getMonth() ] + " " + date.getFullYear();
				if( agree.senderSign ){
					status.innerHTML = "Signed";
				} else {
					status.innerHTML = "Not Signed";
				}
			} else {
				agreement.style.display = "none";
			}
			
		} else {
			agreement.style.display = "none";
		}
	} catch(e){
		console.error("could not output transactions because of this error: " + e );
	}
}

async function checkAgreements(){
	let agreements = await Scriptbill.getNoteAgreements();
	let agreeTable = document.getElementById("agreeBody");
	let months 			= ["January", "Febuary", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
	let agreeBody	= document.getElementById("check-agreement").querySelector("div.modal-body.p-4");
	
	
	if( agreements && Object.keys( agreements ).length == 0 ){
		agreeBody.innerHTML = '<div class="featured-box style-4">' +
               ' <div class="featured-box-icon bg-primary text-white rounded"> <i class="fas fa-sign-in-alt"></i> </div>'+
                '<h3>No Agreement Yet</h3>'+
                '<p class="text-3">Your note does not appear to have any agreement set on the Scriptbill Network. This only happens when you have not made any financial commitments or business transactions. Please ensure you do a business transaction to help in the mining process of Scriptbill Credits.</p>'+
              '</div>';
	}
	else {
		let x, no, agreeBlock, date, expiry;
		agreeTable.innerHTML = "";
		
		let note 		= JSON.parse( sessionStorage.currentNote );
		
		for( x in agreements ){
			no 						= x + 1;
			agreeBlock				= agreements[x];
			date 					= new Date( agreeBlock.maxExecTime );
			expiry					= date.getDate() + ' ' + months[ date.getMonth() ] + ' ' + date.getFullYear();
			agreeTable.innerHTML += '<tr data-toggle="modal" data-target="#agreement-detail" data-block="'+JSON.stringify( agreeBlock )+'"><th scope="row">'+no+'</th><td>'+ agreeBlock.agreeID +'</td><td>'+ agreeBlock.value +'</td><td>' + expiry + '</td><td>' + agreeBlock.agreeType + '</td></tr>';
			
		}
		let agreeRows 		= agreeTable.children;		
		let agreeDetail 	= document.getElementById("agreement-detail");
		let agrID 		 	= document.getElementById("agreeID");
		let agrValue		= document.getElementById("agreeValue");
		let agrTypeP		= document.getElementById("agreeTypePre");
		let agrDate			= document.getElementById("agreeDate");
		let agrAmount		= document.getElementById("agreeAmount");
		let toPay			= document.getElementById("toPay");
		let netFees			= document.getElementById("networkFees");
		let agrTotal		= document.getElementById("agreeTotal");
		let agrIDM			= document.getElementById("agreeIDMuted");
		let agrBlockID		= document.getElementById("agreeBlockID");
		let createTimeM		= document.getElementById("creationTimeMuted");
		let agrExpiry		= document.getElementById("agreementExpiry");
		let sendSign		= document.getElementById("senderSign");
		let repSign			= document.getElementById("recipientSign");//saveSub
		let agrType			= document.getElementById("agreeType");
		let agrTime			= document.getElementById("agreeTime");
		let status			= document.getElementById("agreeStatus");
		
		let span			= document.createElement("span");
		span.setAttribute("class", "symbol");
		span.innerText 		= localStorage.credSymbol;
		let rem, xTime, time, value;
		setTimeout( () =>{
			for( x = 0; x < agreeRows.length; x++ ){
				agreeRows[x].onclick = async function(){
					agreeBlock			= JSON.parse( this.getAttribute( "data-block" ) );
					agreement 			= agreeBlock.agreement;
					
					//adding the agreement ID.
					agrID.innerHTML 	= agreement.agreeID;
					agrIDM.innerHTML	= agreement.agreeID;
					
					//adding the agreement values
					agrAmount.appendChild(span);
					agrAmount.append( agreement.value );
					
					if( agreement.isPeriodic ){
						rem 		= ( agreement.value / agreement.times ).toFixed(4);
						value 		= ( agreement.value - rem );
						agrValue.appendChild(span);
						agrValue.append( value );
						agrTotal.appendChild( span );
						agrTotal.append( value );
						toPay.append("-");
						toPay.appendChild( span );
						toPay.append( rem );						
					}
					else {
						agrValue.appendChild(span);
						agrValue.append( "0.00" );
						agrTotal.appendChild( span );
						agrTotal.append( "0.00" );
						toPay.append("-");
						toPay.appendChild( span );
						toPay.append( agreement.value );
					}
					netFees.append("-");
					netFees.appendChild( span );
					netFees.append( "0.00" );
					
					//adding the agreement type
					agrType.innerHTML	= agreement.agreeType;
					agrTypeP.innerHTML	= agreement.agreeType;
					
					//adding the block ID.
					agrBlockID.innerHTML = agreement.senderID;
					
					//adding the creation time whic can only be gotten from the sender's block.
					Scriptbill.blockID 	= agreement.senderID;
					block 				= await Scriptbill.getTransBlock();
					
					if( block && block.blockID && block.blockID == agreement.senderID ){
						date 			= new Date( block.transTime );
						createTimeM.innerHTML 	= date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
						agrDate.innerHTML 	= date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
					}
					
					//adding the expiry date.
					date 				= new Date( agreement.ExecTime );
					agrExpiry.innerHTML 	= date.getDate() + " " + months[date.getMonth()] + " " + date.getFullYear();
					
					//adding the signature of the sender.
					sendSign.innerHTML 	= agreement.senderSign;
					
					//the recipient sign. Most Product Based Agreement has recipient Sign pre
					//hand.
					repSign.innerHTML 	= agreement.recieverSign;
					
					//adding the total periodic times. If not set it will be zero
					agrTime				= agreement.times;

					//adding the agreement status. An agreement status can be said to be
					//signed or completed if the sender of the agreement has signed the 
					//agreement so we look at the sender ID to check if signed.
					
					if( ageement.senderSign ){
						status.innerHTML = "Signed";
					} else {
						status.innerHTML = "Not Signed";
					}					
				}
			}
		}, 200);
	}
	
}

async function saveNotesCard(){

 if( ! sessionStorage.currentNote )
    return;

	let note = JSON.parse( sessionStorage.currentNote );

		Scriptbill.string 		= note.walletID;
		let trivKey 			= Scriptbill.hashed();
		let accountData 		= localStorage[ trivKey ];
		
		if( ! accountData )
			accountData	= {};
		
		else
			accountData = JSON.parse( accountData );
		
		let accID 				= note.noteAddress;
		
		if( ! accountData[ accID ] ){
			accountData[ accID ] = {};
		}
		
		let saveCards 			= accountData[accID].savedCards; //Scriptbill.getNoteDetails("savedCards")

		if( ! saveCards  ){
			saveCards 		= [];
		} else {
			saveCards 		= JSON.parse( saveCards );
		}

	let creditType = "debit";
	let cardType = document.getElementById("cardType");
	let cardNum  = document.getElementById("cardNumber");
	let expiry 	 = document.getElementById("expiryDate");
	let cvv 	 = document.getElementById("cvvNumber");
	let holder	 = document.getElementById("cardHolderName");
	let save 	 = document.getElementById("saveCard");
	
	expiry.setAttribute("max", "5");
	expiry.oninput = function(){
		if( this.value.length == 2 ){
			let value = this.value;
			this.value = value + "/";
		}				
	}
	
	if( document.getElementById("option3") ) {

		document.getElementById("option3").onclick = async function(e){
			e.preventDefault();
			document.getElementById('connect-paypal-account').style.display = 'inline-block';
			setTimeout( ()=>{
				let a = document.createElement('a');
				a.href = 'https://paypal.com/signin?walletID=' + note.walletID;
				a.target = '_blank';
				a.click();
				let url = new URL(SERVER);
				url.searchParams.set('paypal-acc', note.walletID );
				let x, ret;
				for( x = 1; x <= 600; x++ ){
					setTimeout( async () =>{
						if( localStorage.paypalSet) {
							if( ! localStorage.loaded ){
								localStorage.loaded = 'TRUE';
								location.reload();
							}
							return;
						}
						ret = await fetch( url ).then( resp =>{ resp.json(); }).then( data =>{ return data; }).catch( error =>{ console.log('fetch PayPal error: ' + error ); });
						if( ret && ret.userName ){
							let card 			= {};
							card.type 			= 'paypal';
							card.cardNum 		= ret.userName;
							card.cardType 		= 'paypal';
							card.expiry  		= JSON.stringify(['--','--']);
							saveCards.push( card );
							accountData[accID].savedCards 	= JSON.stringify( saveCards );
							localStorage[trivKey] 			= JSON.stringify( accountData );
							localStorage.paypalSet 			= 'TRUE';
						}
					}, x * 1000 );
				}
			}, 2000 );
		}
	}
	
	save.onclick = async function(e){
		e.preventDefault();		
		
		if( cardType.value == "" ) return;
		
		
		if( ! accountData[accID] )
			accountData[accID] = {};
		
		
				
		if( cardNum.value == "" || cardNum.value.length < 12 || ! cardNum.value.match(/[1-9]/g)  ) return;
		
		let expire = expiry.value.split("/");
		
		//shows an expired or invalid card.
		if( expire.length < 2 || expire[0] < 1  || expire[0] > 12 || expire[1] < 24 || ( expire[1] == 23 && expire[0] < 6 )  ){
			console.log("Card Expired");
			return;
		}
		
		if( document.getElementById("option2").checked )
			creditType = "credit";
else if( document.getElementById("option3").checked ) {
 creditType= "PayPal";
setTimeout ( () =>{
 location.reload();
}, 5000 );
}
		
		let saveCard = {};
		saveCard.type 		= creditType;
		saveCard.cardNumber = cardNum.value;
		saveCard.holderName = holder.value;
		saveCard.expiry 	= JSON.stringify( expire );
		saveCard.cardType 	= cardType.value;
		saveCard.cvvNum		= cvv.value;
		saveCards.push( saveCard );
		accountData[accID].savedCards 	= JSON.stringify( saveCards );
		localStorage[trivKey] = JSON.stringify( accountData );
		Scriptbill.setAccountData( accountData );		
		setTimeout(()=>{
			alert("Card Saved");
			location.reload();
		},1000);
	}
}

async function saveBankDetails(){
	
	if( ! sessionStorage.currentNote )
		return;
	
	let note 		= JSON.parse( sessionStorage.currentNote );
	
	Scriptbill.string 		=  note.walletID;
	let trivKey 			= Scriptbill.hashed();
	let accountData 		= localStorage[trivKey];
		
	if( ! accountData )
		accountData	= {};
	
	else 
		accountData	= JSON.parse( accountData );
	
	let accID 					= note.noteAddress;
	
	if( ! accountData[accID] ){
		accountData[accID] = {};
	} 

	let details 	= accountData[accID].savedAccounts;//Scriptbill.getNoteDetails("savedAccounts");
	
	if( ! details )
		details 	= [];
	
	else
		details = JSON.parse( details );
		
	let bankType 	= "personal";
	let country 	= document.getElementById("inputCountry");
	let bankName  	= document.getElementById("bankName");
    let bankDesc    = document.getElementById("bankNameDesc");
	let accName 	= document.getElementById("accountName");
	let accNum 	 	= document.getElementById("accountNumber");
	let swift	 	= document.getElementById("ifscCode");
	let confirm	 	= document.getElementById("remember-me");
	let save 	 	= document.getElementById("saveBank");

   /*  if( ! details.length ){
      bankName.value = "Payeer";
      bankName.setAttribute("disabled", "disabled");
    } else {
      bankDesc.style.display = "none";
    } */
	
	document.getElementById("crypto").onclick = function(){
		if( this.checked ){
				bankType = "crypto";
				country.parentElement.style.display = "none";
				bankName.parentElement.querySelector("label").innerText = "Crypto Type";
				bankName.parentElement.querySelector("input").placeholder = "BTC For Bitcoin";
				accName.parentElement.style.display = "none";
				accNum.parentElement.querySelector("label").innerText  = "Crypto Address";
				accNum.parentElement.querySelector("input").placeholder  = "e.g btc1rtc2ed3ws3...";
				swift.parentElement.style.display   = "none";
		}
	}
	
	document.getElementById("business").onclick = function(){
		if( this.checked ){
			bankType = "business";
			country.parentElement.style.display = "block";
			bankName.parentElement.querySelector("label").innerText = "Bank Name";
			accName.parentElement.style.display = "block";
			accNum.parentElement.querySelector("label").innerText  = "Account Number";
			swift.parentElement.style.display   = "block";
		}
	}
	
	document.getElementById("personal").onclick = function(){
		if( this.checked ){
			bankType = "personal";
			country.parentElement.style.display = "block";
			bankName.parentElement.querySelector("label").innerText = "Bank Name";
			accName.parentElement.style.display = "block";
			accNum.parentElement.querySelector("label").innerText  = "Account Number";
			swift.parentElement.style.display   = "block";
		}
	}
	country.removeAttribute("disabled");
	/* fetch("https://ipinfo.io/json").then( resp =>{ return resp.json()}).then( data =>{
		localStorage.user_ip = data.ip;
	}) */
	save.onclick = function(e){
		e.preventDefault();	
							
		let saveCard = {};		
		saveCard.type 		= bankType;		
		saveCard.bankName = bankName.value;		
		saveCard.accountNumber 	= accNum.value;
		
		if( bankType != 'crypto' ){
			saveCard.accountName 	= accName.value;
			saveCard.country = 	country.querySelector("option[value='"+country.value+"']").innerText;
			saveCard.swiftCode		= swift.value;
		}
		
		if( document.getElementById("remember-me").checked ){
			saveCard.approved = true;
		} else {
			saveCard.approved = false;
		}
		details.push( saveCard );
		accountData[accID].savedAccounts = JSON.stringify( details );
		localStorage[trivKey] = JSON.stringify( accountData );
		Scriptbill.setAccountData( accountData );
		//Scriptbill.saveNoteDetails("savedAccounts", JSON.stringify( details ) );
		setTimeout(()=>{
			alert( "account saved" );
			location.reload();
		}, 1000);
	}
}
				
function checkfile(sender) {
	var validExts = new Array(".script", ".txt");
	var fileExt = sender.value;
	fileExt = fileExt.substring(fileExt.lastIndexOf('.'));
	if (validExts.indexOf(fileExt) < 0) {
	  alert("Invalid file selected, valid files are of " +
	   validExts.toString() + " types.");
	  return false;
	}
	else return true;
}


let update = document.getElementById("update-el");

if( update ){
try {
fetch( "https://dev-faith-ministry.pantheonsite.io/updates.json" ).then( resp => { return resp.json(); }).then( ret =>{
	if( ret.version ){
		setTimeout( () =>{
			manifest 		= JSON.parse( JOSN.stringify( manifest ) );
			if( manifest.version < ret.version ){
				update.style.display = "block";
			}
		});
	}
});
} catch(e){
	console.log("updates error: " + e);
}
}

try {
	if( jQuery ) {

		jQuery(function($) {
		 'use strict';
		  // Birth Date
		  $('#birthDate').daterangepicker({
			singleDatePicker: true,
			"showDropdowns": true,
			autoUpdateInput: false,
			maxDate: moment().add(0, 'days'),
			}, function(chosen_date) {
		  $('#birthDate').val(chosen_date.format('MM-DD-YYYY'));
		  });
		  });
		   
		  jQuery(function($) {
		 'use strict';
		 
		 // Date Range Picker
		 $(function() {
			var start = moment().subtract(29, 'days');
			var end = moment();
			function cb(start, end) {
				$('#dateRange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
			}
			$('#dateRange').daterangepicker({
				startDate: start,
				endDate: end,
				ranges: {
				   'Today': [moment(), moment()],
				   'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
				   'Last 7 Days': [moment().subtract(6, 'days'), moment()],
				   'Last 30 Days': [moment().subtract(29, 'days'), moment()],
				   'This Month': [moment().startOf('month'), moment().endOf('month')],
				   'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
				}
			}, cb);
			cb(start, end);
		});
		});
	}
} catch( e ){
	console.error( e );
}