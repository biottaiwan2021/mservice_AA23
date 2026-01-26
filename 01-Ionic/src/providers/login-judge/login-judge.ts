import { HttpClient } from '@angular/common/http';
import { Injectable,ViewChild } from '@angular/core';
import { NavController,App } from 'ionic-angular';
import { Idle, DEFAULT_INTERRUPTSOURCES } from '@ng-idle/core';
import { Keepalive } from '@ng-idle/keepalive';

/*
  Generated class for the LoginJudgeProvider provider.

  See https://angular.io/guide/dependency-injection for more info on providers
  and Angular DI.
*/
@Injectable()
export class LoginJudgeProvider {


  idleState = 'Not started.';
  timedOut = false;
  lastPing?: Date = null;


  constructor(public http: HttpClient,public app: App, private idle: Idle, private keepalive: Keepalive) {
    
  }

  read_if_login(){
    // console.log(sessionStorage.getItem('login'))
    if(sessionStorage.getItem('login')=='true'){
      console.log('有 Login 資料')

      this.idle.setIdle(300);
      // sets a timeout period of 5 seconds. after 10 seconds of inactivity, the user will be considered timed out.
      this.idle.setTimeout(10);
      // sets the default interrupts, in this case, things like clicks, scrolls, touches to the document
      this.idle.setInterrupts(DEFAULT_INTERRUPTSOURCES);

      this.idle.onIdleEnd.subscribe(() => { 
        this.idleState = 'No longer idle.'
        console.log(this.idleState);
        this.reset();
      });
      
      this.idle.onTimeout.subscribe(() => {
        this.idleState = 'Timed out!';
        this.timedOut = true;
        console.log(this.idleState);

        alert('您已閒置一段時間，系統將自動登出')
        sessionStorage.clear()
        window.localStorage.clear()
        // let nav = this.app.getRootNav()
        // nav.setRoot('Login2Page',{'redirect':'true'});
        window.location.reload()
      });
      
      this.idle.onIdleStart.subscribe(() => {
          this.idleState = 'You\'ve gone idle!'
          console.log(this.idleState);
          // alert('再不動要登出了')
      });
      
      this.idle.onTimeoutWarning.subscribe((countdown) => {
        this.idleState = 'You will time out in ' + countdown + ' seconds!'
        console.log(this.idleState);
      });
  
      // sets the ping interval to 15 seconds
      // this.keepalive.interval(15);
      // this.keepalive.onPing.subscribe(() => this.lastPing = new Date());
  
      this.reset();

    }
    // else{
    //   let nav = this.app.getActiveNav()
    //   nav.setRoot('Login2Page')
    //   // console.log('沒有 Login 資料')
    // }
  }
  
 
  reset() {
    this.idle.watch();
    this.idleState = 'Started.';
    this.timedOut = false;
  }

}