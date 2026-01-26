import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams, LoadingController } from 'ionic-angular';
import { NetworkProvider } from '../../providers/network/network';

@IonicPage({
  segment: 'forget2/:email/:id'
})
@Component({
  selector: 'page-forget2',
  templateUrl: 'forget2.html',
})
export class Forget2Page {
  old_pass = ''
  new_pass = ''
  confirm_pass = ''
  email = ''
  id = ''
  constructor(public navCtrl: NavController, public navParams: NavParams,public loadingCtrl: LoadingController, public network: NetworkProvider) {
    this.email = this.navParams.get('email')
    this.id = this.navParams.get('id')
  }

  forget2(){
    if(this.new_pass != this.confirm_pass){
      alert("確認密碼有誤!")
    }else{
      let loading = this.loadingCtrl.create({
        spinner: 'hide',
        content: `<img src="assets/imgs/spinner.gif" />`,
      });
      let formData = new FormData();
      formData.append('email',this.email)
      // formData.append('old_pass',this.old_pass)
      formData.append('new_pass',this.new_pass)
      formData.append('confirm_pass',this.confirm_pass)
      formData.append('forget_id',this.id)
      console.log(this.email)
      loading.present()
      // this.network.forget2(formData).then(data => {
      //   loading.dismissAll()
      //   alert(data)
      //   if(data == '密碼修改完成，謝謝'){
      //     this.navCtrl.push('Login2Page')
      //   }
        
      // }).catch(error=>{
      //   alert("修改失敗!")
      //   console.log(error)
      //   loading.dismissAll()
      // })
    }

    
  }

}
