import { Component } from '@angular/core';
import { NavController } from 'ionic-angular';
@Component({
  selector: 'popover',
  templateUrl: 'popover.html'
})
export class PopoverComponent {

  text: string;
  // items = [
  //   // {name:'下載',icon:'md-download'},
  //   {name:'搜尋',icon:'md-search',page:SettingPage},
  //   {name:'切換',icon:'md-swap',page:SettingPage},
  //   {name:'下載',icon:'md-download',page:SettingPage},
  //   {name:'設定',icon:'md-settings',page:SettingPage},
  //   {name:'登出',icon:'md-exit',page:SettingPage},
  // ]
  constructor(public navCtrl: NavController) {

  }

  jumpPage(page){
    this.navCtrl.push(page)
  }

}
