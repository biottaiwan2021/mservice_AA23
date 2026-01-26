import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams } from 'ionic-angular';
import { LoginJudgeProvider } from '../../providers/login-judge/login-judge'
// import { CallrepairPage } from '../callrepair/callrepair'
// import { History2Page } from '../history2/history2'

@IonicPage()
@Component({
  selector: 'page-main',
  templateUrl: 'main.html',
})
export class MainPage {

  tab1 = 'BoardPage'
  tab2 = 'MailPage'
  tab3 = 'MaintainPage'
  tab4 = 'SitePage'
  tab5 = 'SetPage'
  constructor(public navCtrl: NavController, public navParams: NavParams, public login: LoginJudgeProvider) {
    this.login.read_if_login()
  }


}
