import { Component } from "@angular/core";
import {
  IonicPage,
  NavController,
  NavParams,
  LoadingController,
  PopoverController,
  App,
} from "ionic-angular";
import * as moment from "moment";
import { NetworkProvider } from "../../providers/network/network";
import { Observable } from "rxjs/Observable";
import { HttpClient } from "@angular/common/http";
import { BigimageComponent } from "../../components/bigimage/bigimage";
import { MaintainPage } from "../maintain/maintain";

@IonicPage()
@Component({
  selector: "page-callrepair",
  templateUrl: "callrepair.html",
})
export class CallrepairPage {
  row = [];
  row3 = [];
  row4 = [];
  img_show_array = [];
  img_send_array = [];
  number = "";
  date = "";
  a1 = "";
  a2 = "";
  a3 = "";
  a4 = "";
  a5 = "";
  a6 = "";
  a7 = "";
  a8 = "";
  a9 = "";
  a10 = "";
  class: any;
  class1 = ["電器", "給水", "消防", "通風", "空調", "照明", "其他"];
  class2 = ["防火門", "維修門", "門", "拉門", "指示燈", "窗", "門窗", "其他"];
  emailToSend = [];
  option = "";
  option2 = "";
  option3 = "";
  option4 = "";
  option5 = "";
  option6 = "";
  option7 = "";
  email = "";
  email_copy = "";
  content = "";
  stage = "";
  character = "";
  email_data = [];
  ca_name1 = "";
  ca_name2 = "";
  ca_name3 = "";
  clean_code = "";
  reply_content = "";
  inform_content = "";
  push_notification = "";
  case = "AA23"; // 文林北路案件代碼

  area_list = []; // 地點
  item_list = []; // 需要修繕的器具

  basic_data = []; // 建物基本資料
  addr_arr = []; // 修繕申請地址
  floor_arr = []; // 樓層
  constructor(
    public navCtrl: NavController,
    public navParams: NavParams,
    public network: NetworkProvider,
    public loadingCtrl: LoadingController,
    public http: HttpClient,
    public popoverCtrl: PopoverController,
    public app: App
  ) {
    var date = new Date().toISOString();
    this.date = moment(date).format("YYYY-MM-DD");
    this.ca_name1 = window.localStorage.getItem("character");
    this.ca_name2 = window.localStorage.getItem("name");
    this.ca_name3 = window.localStorage.getItem("email");
    this.read_basic_data();
    this.read_email_from_sheet();
  }

  ionViewDidEnter() {
    if (window.localStorage.getItem("login_session_id") != "mservice_AA23") {
      sessionStorage.clear();
      window.localStorage.clear();
      let nav = this.app.getRootNav();
      nav.setRoot("Login2Page", { redirect: "true" });
    }
  }

  // 回到前一頁
  back() {
    this.navCtrl.push(MaintainPage);
  }

  fileChange(event) {
    // console.log(event.target.files.length)
    for (let i = 0; i <= event.target.files.length; i++) {
      if (event.target.files && event.target.files[i]) {
        let reader = new FileReader();
        // this.img_send_array[i] = event.target.files[i];
        this.img_send_array.push(event.target.files[i]);
        reader.onload = (event: any) => {
          // this.img1 = event.target.result;
          // this.img_show_array[i] = event.target.result;
          this.img_show_array.push(event.target.result);

          console.log(this.img_show_array);
          // console.log(this.img1)
        };
        reader.readAsDataURL(event.target.files[i]);
      }
    }
  }

  // 提交表單
  callrepair() {
    let loading = this.loadingCtrl.create({
      spinner: "hide",
      content: `<img src="assets/imgs/spinner.gif" />`,
    });
    let formData = new FormData();
    for (var i = 0; i < this.img_send_array.length; i++) {
      let file = this.img_send_array[i];
      if (this.img_send_array[i] != undefined && file != "") {
        formData.append("img_data[]", file, this.date + "_" + file.name);
        console.log(this.date + "_" + file.name);
        console.log(file);
      } else {
        console.log("無此資料");
      }
    }
    formData.append("a1", this.a1);  //樓層
    formData.append("a2", this.a2);  //地點
    formData.append("a3", this.a3);  //聯絡人
    formData.append("a4", this.a4);  //電話
    formData.append("a5", this.a5);  //敘述
    formData.append("a6", this.a6);  //設施(?)
    formData.append("case", this.case);

    formData.append("ca_name2", this.ca_name2);  //使用者名稱
    formData.append("ca_name3", this.ca_name3);  //ming

    formData.append("option", this.option);
    formData.append("email", this.email); // 通知的業務主辦
    formData.append("email_copy", this.email_copy);
    formData.append("reply_content", this.reply_content);
    formData.append("inform_content", this.inform_content);
    formData.append("character", this.character);
    formData.append("push_notification", this.push_notification);

    console.log('a1:',this.a1);
    console.log('a2:',this.a2);
    console.log('a3:',this.a3);
    console.log('a4:',this.a4);
    console.log('a5:',this.a5);
    console.log('a6:',this.a6);
    console.log('case:',this.case);
    console.log('ca_name2:',this.ca_name2);
    console.log('ca_name3:',this.ca_name3);
    console.log('option:',this.option);
    console.log('email:',this.email);
    console.log('email_copy:',this.email_copy);
    console.log('reply_content:',this.reply_content);
    console.log('inform_content:',this.inform_content);
    console.log('character:',this.character);
    console.log('push_notification:',this.push_notification);

    if (this.option == "") {
      alert("地址欄位不得為空");
    } else if (this.a1 == "") {
      alert("樓層欄位不得為空");
    } else if (this.a3 == "") {
      alert("聯絡人欄位不得為空");
    } else if (this.a3.length > 10) {
      alert("聯絡人欄位不得超過10碼");
    } else if (this.a4 == "") {
      alert("電話欄位不得為空");
    } else if (this.a6 == "") {
      alert("設備欄位不得為空");
    } else if (this.a5.length > 200) {
      alert("敘述欄位不得超過200字");
    } else {
      loading.present();
      console.log(this.img_send_array);
      this.network
        .send_callrepair_data(formData)
        .then((data) => {
          this.navCtrl.pop();
          loading.dismissAll();
          alert(data);
          console.log(data);
        })
        .catch((error) => {
          alert("叫修失敗!");
          loading.dismissAll();
          console.log(error);
        });
    }
  }
  

  // 讀取角色資料(讀取業務主辦email)
  read_email_from_sheet() {
    let code = window.localStorage.getItem("code").split("/");
    console.log(code[8]);
    this.emailToSend = [];
    let data: Observable<any>;
    data = this.http.get( // 璞真人員登入帳密
      "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_email_from_sheet2.php?id=" +
        code[8]
    );
    data.subscribe(
      (result) => {
        // this.items = result;
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if (result == null || result == "") {
          result = [];
        } else {
          this.emailToSend = result;
          this.email = this.emailToSend[0]["email"]; // 通知信箱
          this.email_copy = this.emailToSend[0]["email_copy"]; // 副本信箱
          this.reply_content = this.emailToSend[0]["reply_content"]; // 回覆內容
          this.inform_content = this.emailToSend[0]["inform_content"]; // 通知內容
          this.stage = this.emailToSend[0]["stage"]; // 階段
          this.character = this.emailToSend[0]["character"]; // 角色
          this.clean_code = this.emailToSend[0]["clean_code"]; // 編碼
          this.push_notification = this.emailToSend[0]["push_notification"]; // 推播對象
          console.log(`寄件對象: ${this.email}`)
        }
      },
      (error) => {
        console.log(error.message)
        console.log("系統讀取資訊有誤!");
      }
    );
  }

  // 讀取個人資料(無使用)
  load_login_email() {
    // let data: Observable<any>;
    // this.email_data = []
    // data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA05/read_login_single_email.php?name='+window.localStorage.getItem('name')+'&case='+window.localStorage.getItem('case'));
    // data.subscribe(result => {
    //   result = JSON.stringify(result);
    //   result = JSON.parse(result);
    //   if(result==null || result==""){
    //     result = []
    //     console.log("系統讀取資訊有誤!")
    //     sessionStorage.clear()
    //     window.localStorage.clear()
    //     window.location.reload()
    //   }else{
    //     this.email_data = result
    //     this.ca_name1 = this.email_data[0]['character'] // 角色
    //     this.ca_name2 = this.email_data[0]['name'] // 姓名
    //     this.ca_name3 = this.email_data[0]['pc_account'] // 個人信箱
    //     this.case = this.email_data[0]['case'].split('-')[1] // 案件編碼
    //   }
    // },error=>{
    //   console.log("系統讀取資訊有誤!")
    //   console.log(error)
    // });
  }

  showImage(ev: any, url) {
    let popover = this.popoverCtrl.create(BigimageComponent, { url: url });
    popover.present();
  }

  delete_image(i) {
    this.img_send_array.splice(i, 1);
    this.img_show_array.splice(i, 1);
  }

  // 樓層更換
  change_floor() {
    console.log(this.a1)
    this.area_list = [];
    let data: Observable<any>;
    data = this.http.get(
      "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_data_auto_complete_area_GS.php?case_name=文林北路&floor=" +
        this.a1
    );
    data.subscribe(
      (result) => {
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if (result == null || result == "") {
          result = [];
          console.log("none");
        } else {
          this.area_list = result;
          this.a2 = "";
          this.a6 = "";
        }
      },
      (error) => {
        console.log("系統讀取資訊有誤!");
      }
    );
  }

  // 地點更換，修繕器具更換
  change_area() {
    this.item_list = [];
    let data: Observable<any>;
    data = this.http.get(
      "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_data_auto_complete_item_GS.php?case_name=文林北路&floor=" +
        this.a1 +
        "&area=" +
        this.a2
    );
    data.subscribe(
      (result) => {
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if (result == null || result == "") {
          result = [];
          console.log("none");
        } else {
          this.item_list = result;
          this.a6 = "";
        }
      },
      (error) => {
        console.log("系統讀取資訊有誤!");
      }
    );
  }

  read_basic_data() {
    this.basic_data = [];
    let data: Observable<any>;
    data = this.http.get(
      "https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_basic_data.php"
    );
    data.subscribe((result) => {
      result = JSON.stringify(result);
      result = JSON.parse(result);
      if (result == null) {
        result = [];
      }
      this.basic_data = result;
      this.basic_data.forEach((element) => {
        if (this.addr_arr.indexOf(element["address"]) == -1) {
          this.addr_arr.push(element["address"]);
        }
      });
      this.addr_arr.sort();
      if (this.addr_arr.length > 0) {
        // 預設選項為第一個
        this.option = this.addr_arr[0];
        this.address_change();
      }
    });
  }

  // 抓取基本資料(哪一棟，樓層，有幾戶 etc)
  address_change() {
    this.floor_arr = [];
    let upFloor = [];
    let underFloor = [];
    let floor = [];
    let upFloorRecord = [];
    let underFloorRecord = [];
    let floorRecord = [];
    let i = 0;
    this.basic_data.forEach((element) => {
      if (element["address"] == this.option) {
        for (i = parseInt(element["underFloor"]); i >= 1; i--) {
          if (upFloorRecord.indexOf("B" + i + "F") == -1) {
            upFloor.push([
              "B" + i + "F",
              "B" +
                ("0" + i.toString()).substring(("0" + i.toString()).length - 2),
            ]);
            upFloorRecord.push("B" + i + "F");
          }
        }
        for (
          i = parseInt(element["floorStart"]);
          i <= parseInt(element["floorFinish"]);
          i++
        ) {
          if (floorRecord.indexOf(i + "F") == -1 && i != 0) {
            floor.push([i + "F", i + "F"]);
            floorRecord.push("B" + i + "F");
          }
        }
        for (i = 1; i <= parseInt(element["upFloor"]); i++) {
          if (underFloorRecord.indexOf("R" + i + "F") == -1) {
            underFloor.push([
              "R" + i + "F",
              "R" +
                ("0" + i.toString()).substring(("0" + i.toString()).length - 2),
            ]);
            underFloorRecord.push("R" + i + "F");
          }
        }
      }
    });

    upFloor.forEach((element) => {
      this.floor_arr.push(element);
    });
    floor.sort(function (a, b) {
      if (a[0].length > b[0].length) {
        return 1;
      } else if (a[0].length == b[0].length) {
        if (a[0] > b[0]) {
          return 1;
        } else {
          return -1;
        }
      }
      return -1;
    });
    floor.forEach((element) => {
      this.floor_arr.push(element);
    });
    underFloor.forEach((element) => {
      this.floor_arr.push(element);
    });

    this.a1 = "";
  }
}
