if(  ( sessionStorage.uploadedNote || localStorage.uploadedNote ) && ! sessionStorage.currentNote ){
	
	let upload = sessionStorage.uploadedNote ? sessionStorage.uploadedNote.toString() : localStorage.uploadedNote.toString();
	upload     = upload.replace('[object Object]', '');
	
	console.log("upload: " + upload);
	
	if( upload && ( upload.match(/[a-z]/gi) || upload.match( /[2-9]/g ) ) != null && local.user_id > 0 ){
		alert( "Uploaded Note Will Soon Be Deleted, Even Though Found!!!" );
		
		delete sessionStorage.uploadedNote;
		conUrl.searchParams.set( "logoutUser", "TRUE" );
		conUrl.searchParams.set( "ajax_nonce", local.nonce );
		fetch( conUrl ).then( response => { 
					return response.text();
		}).then( result => {
			
			if( result.includes( 'loggedout' ) )
				window.location.href = loginUrl;
		});
	
	} 
	else if( local.user_id > 0 ){
		 if( ! sessionStorage.uploadedNote && localStorage.uploadedNote ){
			sessionStorage.uploadedNote = localStorage.uploadedNote;
		}					
					
		let pass = "";
			
		if( ! sessionStorage.currentNote ){
			
			if( sessionStorage.user_input ){
				Scriptbill.user_input 	= true;
				pass					= sessionStorage.user_input;			
			}
			console.log("constructing Scriptbills, Password:  " + pass, "The Upload " + upload );
			var scriptBill = new Scriptbill("","", pass, upload);
		}

		setTimeout( async function(){
			if( sessionStorage.currentNote ) {
				localStorage.currentNote 	= sessionStorage.currentNote;
				let currentNote 			= JSON.parse( sessionStorage.currentNote );
				let accountData 			= await getAccountData();
				
				if( ! accountData[ currentNote.noteAddress ] || ! accountData[ currentNote.noteAddress ].username ){
					try {
						let user 		= JSON.parse( local.user );
						setAccountData( document.createElement('button'), user.data.display_name, user.data.user_login, user.data.user_email, "", "" );
					} catch( e ) {
						console.error( e );
					}					
				}
				if( local.currentNote ){
					try {
						let savedNote 				= JSON.parse( local.currentNote );
							
						if( currentNote.transTime < savedNote.transTime ){
							sessionStorage.currentNote = local.currentNote;
							localStorage.currentNote = local.currentNote;
						}
					} catch( e ){
						console.error( e );
					}
				}
					
				let curNote, x, sesNote;
						
				sesNote = sessionStorage.currentNote;
						
				let pass     			= Scriptbill.generateKey(30);
				Scriptbill.set_pass 	= pass;
				currentNote			 	= Scriptbill.chunk_data( sesNote );
				
				for( x = 0; x < currentNote.length; x++ ) {
					curNote = currentNote[x];
					conUrl.searchParams.set("currentNote", curNote );
					conUrl.searchParams.set("currentCount", x );
					conUrl.searchParams.set( "ajax_nonce", local.nonce );
					fetch( conUrl );
				}
					
				conUrl.search = "";
							
				conUrl.searchParams.set("currentKey", pass );
				conUrl.searchParams.set( "ajax_nonce", local.nonce );
				fetch( conUrl ).then( response =>{ return response.text() } ).then( result =>{ console.log( "current key result: "+result ); } );
				sessionStorage.currentNote 	= sesNote;
				localStorage.currentNote 	= sesNote;
				delete sessionStorage.uploadedNote;
				delete localStorage.uploadedNote;
								
			}
			else if( ! location.href.includes("wp-admin") && ! location.href.includes("cmbf-registration.php") ){
				let conf = confirm("No note found on this Scriptbill site!!! The Password you entered may be incorrect or empty. If you still want to use this app, is recommended you create a new note or log out now. Press OK to create a new note or CANCEL to log out.");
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
					
					
					Scriptbill.defaultScriptbill.noteType = local.credit_type ? local.credit_type : "NGNCRD";

					if( local.BM_KEY )
						Scriptbill.defaultScriptbill.BMKey 		= local.BM_KEY;
					
					let url = new URL( location.href );
					let refCode = url.searchParams.get("script_ref");
					
					if( ! refCode && localStorage.scriptbill_referer ){
						refCode = localStorage.scriptbill_referer;
					}
					
					if( ! refCode || refCode.length < 10 )
						Scriptbill.defaultScriptbill.referee 	= prompt("Please enter a ten digit referer code. This will help assign you to a Scriptbill network group. Wrong referee code means, no group in the Scriptbill network", local.site_referer_code ? local.site_referer_code : "");
					
					else 
						Scriptbill.defaultScriptbill.referee = refCode;
					
					alert("Please Wait While Your Scriptbill Note is Generating in the Background...");
					
					Scriptbill.createNewScriptbillWallet().then( block =>{
						if( block && block.blockID && block.transType == "CREATE"){
							alert("Scriptbill Note Generated, Please Wait While We Set Your Note...");
							setTimeout( ()=>{
								if( sessionStorage.currentNote  ) {
									let note 	= JSON.parse( sessionStorage.currentNote );
									alert( "Your Newly Generated Note Address Is: " + note.noteAddress + " Created For This Wallet: " + note.walletID + "...." );
									localStorage.currentNote 		= sessionStorage.currentNote;
									let user 						= JSON.parse( local.user );
									setAccountData( document.createElement('button'), user.data.display_name, user.data.user_login, user.data.user_email, "", "" ).then( set =>{
										location.href 					= dashboardUrl;
									});									
								} else {
									alert("Error Creating Scriptbill Note!!!");
								}
							}, 5000);							
						} else {
							alert( "Error Creating Scriptbill Note!!!" );
						}
					});								
				}
				
			}
		}, 10000);			
		
	}
	
}
