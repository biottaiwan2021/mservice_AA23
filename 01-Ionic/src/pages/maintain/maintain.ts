import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams ,App} from 'ionic-angular';
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';

/**
 * Generated class for the MaintainPage page.
 *
 * See https://ionicframework.com/docs/components/#navigation for more info on
 * Ionic pages and navigation.
 */

@IonicPage()
@Component({
  selector: 'page-maintain',
  templateUrl: 'maintain.html',
})

export class MaintainPage {
  imageUrl1: string = 'assets/imgs/fix_apply.png'; // 修繕申請灰色圖片
  imageUrl2: string = 'assets/imgs/fix_progress.png'; // 修繕進度灰色圖片

  constructor(public navCtrl: NavController, public navParams: NavParams, public http:HttpClient,public app: App) {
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

  callrepair() {
    this.imageUrl1 = 'assets/imgs/call_repair.png'; // 藍色圖片
    setTimeout(() => {
      this.navCtrl.push('CallrepairPage')
      this.imageUrl1 = 'assets/imgs/fix_apply.png' // 換回灰色圖片
    }, 100)
  }
  
  repairhistory() {
    // let data: Observable<any>;
    // data = this.http.get('http://ici-biot.com/ici/ap/ionic_app/mservice_AA05/read_newest_data.php?email=' + window.localStorage.getItem('email') +'&case=AA05');
    // data.subscribe(result => {
    //     result = JSON.stringify(result);
    //     result = JSON.parse(result);
    //     if(result == null || result == undefined || result == ""){
    //       alert("尚未有叫修紀錄!")
    //     }else{
    //       this.navCtrl.push('RepairprogressPage')
    //     }
    // },error=>{
    //   console.log(error)
    //   alert("尚未有叫修紀錄!")
    // })
    this.imageUrl2 = 'assets/imgs/repair_record.png'; // 藍色圖片
    setTimeout(() => {
      this.navCtrl.push('RepairhistoryPage')
      this.imageUrl2 = 'assets/imgs/fix_progress.png' // 換回灰色圖片
    }, 100)
  }
}
