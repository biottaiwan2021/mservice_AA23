import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';

@Injectable()
export class NetworkProvider {

  constructor(public http: HttpClient) {
  }
  send_callrepair_data(formdata: any){ // 寄出叫修表單
    let url:string = "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/send_callrepair_data.php";
    let request = this.http.post(url, formdata);
    return request.toPromise();
  }
  register(formdata: any){ // 註冊功能
    let url:string = "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/register_mo.php";
    let request = this.http.post(url, formdata);
    return request.toPromise();
  }
  forget1(formdata: any){ // 忘記密碼
    let url:string = "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/forget1_mo.php";
    let request = this.http.post(url, formdata);
    return request.toPromise();
  }
  // forget2(formdata: any){ // 設定新密碼
  //   let url:string = "https://ici-biot.com/ici/ap/ionic_app/mservice_AA21/forget2.php";
  //   let request = this.http.post(url, formdata);
  //   return request.toPromise();
  // }
  password_change(formdata: any) { // 設定新密碼
    let url: string = 'https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/password_change.php';
    let request = this.http.post(url, formdata);
    return request.toPromise();

  }
  get_vertify(formdata: any){ // 註冊信箱驗證
    let url:string = "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/get_vertify_mo.php";
    let request = this.http.post(url, formdata);
    return request.toPromise();
  }
}
