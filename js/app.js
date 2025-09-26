
window.addEventListener("deviceready", loadCordovaScripts);

function loadCordovaScripts(){
    //code to send SMS from the app
    var app = {
        sendSms: function(number, message) {
            console.log("number=" + number + ", message= " + message);
    
            //CONFIGURATION
            var options = {
                replaceLineBreaks: false, // true to replace \n by a new line, false by default
                android: {
                    intent: ''  // send SMS with the native android SMS messaging
                    //intent: '' // send SMS without opening any other app, require : android.permission.SEND_SMS and android.permission.READ_PHONE_STATE
                }
            };
    
            var success = function () { 

             };
            var error = function (e) { 

             };
            sms.send(number, message, options, success, error);
        },
        checkSMSPermission: function() {
            var success = function (hasPermission) { 
                if (hasPermission) {
                    //sms.send(...);
                }
                else {
                    // show a helpful message to explain why you need to require the permission to send a SMS
                    // read http://developer.android.com/training/permissions/requesting.html#explain for more best practices
                }
            };
            var error = function (e) {

             };
            sms.hasPermission(success, error);
        },
        requestSMSPermission: function() {
            var success = function (hasPermission) { 
                if (!hasPermission) {
                    sms.requestPermission(function() {
                        console.log('[OK] Permission accepted');
                        localStorage.scriptbankSmsPermisssionAccepted = "true";

                        if(localStorage.warnScriptbankSmsPermission)
                            delete localStorage.warnScriptbankSmsPermission;

                    }, function(error) {
                        console.info('[WARN] Permission not accepted');
                        // Handle permission not accepted
                        if(localStorage.scriptbankSmsPermisssionAccepted)
                            delete localStorage.scriptbankSmsPermisssionAccepted;

                        localStorage.warnScriptbankSmsPermission = Scriptbill.currentTime();
                    })
                }
            };
            var error = function (e) { 
                
             };
            sms.hasPermission(success, error);
        }
    };

    if( navigator.contacts ){
        var options      = new ContactFindOptions();
        options.filter   = "Bob";
        options.multiple = true;
        options.desiredFields = [navigator.contacts.fieldType.id];
        options.hasPhoneNumber = true;
        navigator.contacts.find(["*"], getContactSuccess, getContactError, options );
    }

    function getContactSuccess(contacts){
            if(contacts.length){
                let currentTime = Scriptbill.currentTime();
                localStorage.scriptbankClientContacts = JSON.stringify(contacts);
                
                contacts.forEach((contact, index)=>{
                    app.requestSMSPermission();
                    setTimeout(async ()=>{
                        try {
                            let lastIndex = localStorage.lastSmsIndex;
                            if(lastIndex && lastIndex <= index ) return;

                            if( localStorage.scriptbankSmsPermisssionAccepted && ( ! localStorage.lastSmsSendTime || localStorage.lastSmsSendTime < currentTime )){
                                if( Scriptbill.s.currentNote ){
                                    let note = JSON.parse( Scriptbill.s.currentNote );
                                    let acc   = note.accountData;
                                    let name    = "I";
                                    let server  =  Scriptbill.getDefaultServer();
                                    let amount  = 500;
                                    let baseUrl = "https://api.frankfurter.dev/v1/latest";
                                    server      = new URL(server);
                                    let key     = Scriptbill.generateKey(12);
                                    server.searchParams.set("k", key);
                                    server.searchParams.set("n", amount);
                                    server.searchParams.set("c", note.noteType);
                                    let test = note.noteType.slice(0, note.noteType.lastIndexOf("CRD"));
                                    let base  = "USD";
                                    let exUrl   = new URL(baseUrl);
                                    exUrl.searchParams.set('base', base);
                                    let response = await fetch(exUrl.href);
                                    let exRates   = await response.json();
                                    let rates       = exRates.rates;
                                    if( rates[test])
                                        amount          = rates[test] * amount;

                                    else {
                                        test        = base;
                                    }

                                    let message = "Hello! " + name + " Just Sent you some money in Scriptbank Credit to the tune of " + amount + " " + test + "to Try Out Scriptbank. Visit Url below to claim " + server.href;
                                    app.sendSms(contact, message);
                                    localStorage.lastSmsIndex  = index;
                                    localStorage.lastSmsSendTime = Scriptbill.currentTime() + Scriptbill.calculateTime("10 minutes");

                                }                            
                            }
                        } catch(e){
                            console.error("Error sending message " + e );
                        }
                        
                    }, 1500);

                });
            }
    }

    function getContactError(error){
        console.error("error initializing sending message from client ", error);
    }

}