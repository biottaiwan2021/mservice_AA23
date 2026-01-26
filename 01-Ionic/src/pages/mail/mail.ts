import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams ,App} from 'ionic-angular';

/**
 * Generated class for the MailPage page.
 *
 * See https://ionicframework.com/docs/components/#navigation for more info on
 * Ionic pages and navigation.
 */

@IonicPage()
@Component({
  selector: 'page-mail',
  templateUrl: 'mail.html',
})
export class MailPage {

  constructor(public navCtrl: NavController, public navParams: NavParams,public app: App) {
  }

  ionViewDidEnter(){
    // console.log(window.localStorage.getItem('login_session_id'))
    console.log(`mservice: ${window.localStorage.getItem('login_session_id')}`)
    if(window.localStorage.getItem('login_session_id') != "mservice_AA23"){
      sessionStorage.clear()
      window.localStorage.clear()
      let nav = this.app.getRootNav()
      nav.setRoot('Login2Page',{'redirect':'true'});
    }
  }

  ionViewDidLoad() {
    console.log('ionViewDidLoad MailPage');
  }

}
