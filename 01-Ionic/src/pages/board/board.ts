import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams, LoadingController ,App } from 'ionic-angular';
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';
import {animate, state, style, transition, trigger} from '@angular/animations';

/**
 * Generated class for the BoardPage page.
 *
 * See https://ionicframework.com/docs/components/#navigation for more info on
 * Ionic pages and navigation.
 */

@IonicPage()
@Component({
  selector: 'page-board',
  templateUrl: 'board.html',
  animations: [
      trigger('moreInfo', [
          state('close', style({height:'9em'})), // 縮起來的欄位長度
          state('open', style({height:'60%'})), // 打開的欄位高度
          // keyframes多階段動畫(任何狀態切換的時候都使用該動畫)
          transition('close => open', animate('500ms ease-in')),
          transition('open => close', animate('500ms ease-in')),
          ])
      ]
})

export class BoardPage {

  board_data = [] //公告欄內容
  card_height = [] // 每個欄位高度
  state = [];
  notify = ""
  constructor(
    public navCtrl: NavController, 
    public navParams: NavParams,
    public http:HttpClient,
    public loadingCtrl: LoadingController,
    public app: App
  ) {
    this.load_board_data()
  }

  ionViewDidEnter(){
    // console.log(window.localStorage.getItem('login_session_id'))
    if(window.localStorage.getItem('login_session_id') != "mservice_AA23"){
      sessionStorage.clear()
      window.localStorage.clear()
      let nav = this.app.getRootNav()
      nav.setRoot('Login2Page',{'redirect':'true'});
    }
  }

  //讀取公告欄資訊
  load_board_data(){
    let data: Observable<any>;
    this.board_data = [];
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/load_board_data.php');
    data.subscribe(result => {
        result = JSON.stringify(result);
        result = JSON.parse(result);
        console.log(result);
        this.board_data = result
        this.board_data.forEach(element => {
          this.card_height.push('')
          this.state.push('close')
        });
    });
  }

  more(number){
    this.card_height[number] = '10em'
  }

  moreInfo(number){
    if(this.state[number] == 'open'){
      this.state[number] = "close";
    }else{
      this.state[number] = "open";
    }    
  }

  // 最上方跑馬燈通知
  check_notify(){
    this.notify = ""
    let data: Observable<any>;
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/check_notify.php');
    data.subscribe(result => {
      console.log(result);
      
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if(result != null || result != undefined){
          this.notify = result
        }
    },error=>{
      console.log(error)
    });
  }

}
