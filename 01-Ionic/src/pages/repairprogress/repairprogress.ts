import { Component } from '@angular/core';
import { IonicPage, NavController, NavParams,PopoverController  ,App} from 'ionic-angular';
import { Observable } from 'rxjs/Observable';
import { HttpClient } from '@angular/common/http';
import { BigimageComponent } from '../../components/bigimage/bigimage';
import { MaintainPage } from '../maintain/maintain';
import { RepairhistoryPage } from '../repairhistory/repairhistory';



@IonicPage()
@Component({
  selector: 'page-repairprogress',
  templateUrl: 'repairprogress.html',
})
export class RepairprogressPage {
  
  color_array = [`--color1`,`--color2`,`--color3`,`--color4`,`--color5`,`--color6`,`--color7`,`--color8`,`--color9`,`--color10`]
  selectedIndex = 1
  all_data = [] // 存放 read_newest_data()抓取的資料
  sales_CR_date = ''
  sales_list_number = ''
  sales_CR_description = ''
  sales_CR_floor = ''
  sales_CR_area = ''
  sales_CR_household = ''
  sales_DO_BH_item = ''
  sales_DO_BH_equipment = ''

  imgUrl = []
  imgUrl1 = []
  imgUrl2 = []
  count_number = -1
  file_array = []

  status: string = ''; // 叫修進度

  user: string = ''; // 登入者email
  isPJ:boolean = false; // 是否為璞真人員
  imageToPass: any = []; // 顯示的照片

  repairprogress_data: any // 修繕進度細節資料

  constructor(public navCtrl: NavController, public navParams: NavParams, public http:HttpClient,public popoverCtrl: PopoverController,public app: App) {
    this.repairprogress_data = {
      sales_CR_date: '',
      sales_list_number: '',
      sales_CR_household: '',
      sales_CR_floor: '',
      sales_DO_BH_item: '',
      sales_DO_BH_equipment: '',
      sales_CR_description: ''
    }
    this.status = this.navParams.get('status') ? this.navParams.get('status') : sessionStorage.getItem('status'); // 叫修進度
    this.isPJ = this.navParams.get('isPJ') ? this.navParams.get('isPJ') : JSON.parse(sessionStorage.getItem('isPJ')); // 是否為璞真人員
    this.read_newest_data();
  }
  

  ionViewDidEnter(){
    if(window.localStorage.getItem('login_session_id') != "mservice_AA23"){
      sessionStorage.clear()
      window.localStorage.clear()
      let nav = this.app.getRootNav()
      nav.setRoot('Login2Page',{'redirect':'true'});
      
    }
  }

  // 回到前一頁
  back() {
    this.navCtrl.push(RepairhistoryPage);
  }
  // 讀取最新資料
  read_newest_data(){
    let data: Observable<any>;
    this.all_data = []

    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_newest_data.php?email=' + window.localStorage.getItem('email') +'&case=AA23&sales_id='+ window.localStorage.getItem('sales_id'));
    data.subscribe(result => {
        result = JSON.stringify(result);
        result = JSON.parse(result);

        this.all_data = result
        console.log(this.all_data);
        console.log( this.count_number+'-/-/-/-/')
        if(this.all_data[0]['sales_DO_status']=='已完成'){
          this.count_number+=1
        }
        if(this.all_data[0]['sales_AC_status']=='已完成'){
          this.count_number+=1
        }
        if(this.all_data[0]['sales_AM_status']=='已完成'){
          this.count_number+=1
        }
        if(this.all_data[0]['sales_FM_status']=='已完成'){
          this.count_number+=1
        }
        console.log( this.count_number+'-/-/-/-/')
        this.sales_CR_date = this.all_data[0]['sales_CR_date']
        this.sales_list_number = this.all_data[0]['sales_case_number']+'-'+this.all_data[0]['sales_list_number']+'-'+this.all_data[0]['sales_list_number2']
        this.sales_CR_description = this.all_data[0]['sales_CR_description']
        this.sales_CR_floor = this.all_data[0]['sales_CR_floor']
        this.sales_CR_household = this.all_data[0]['sales_CR_household']
        this.sales_CR_area = this.all_data[0]['sales_CR_area']
        this.sales_DO_BH_item = this.all_data[0]['sales_DO_BH_item']
        this.sales_DO_BH_equipment = this.all_data[0]['sales_DO_BH_equipment']
        this.loadImageUrl(this.all_data[0]['sales_id'])

        this.selectedIndex = this.count_number + 1
        console.log(this.selectedIndex)
        for(let i=0;i<this.color_array.length;i++){
          if(i<this.selectedIndex){
            document.documentElement.style.setProperty(this.color_array[i], 'rgb(84,110,145)');
          }else if(i==this.selectedIndex){
            document.documentElement.style.setProperty(this.color_array[i], 'rgb(192,80,77)');
          }else{
            document.documentElement.style.setProperty(this.color_array[i], 'rgb(160, 160, 160)');
          }
          console.log(i)
        }

    },error=>{
      alert("讀取資料有誤!")
      console.log(error)
    });
  }



  // 讀取照片
  loadImageUrl(quick_id){
    this.imgUrl = [] // 儲存照片或影片
    let data: Observable<any>;
    data = this.http.get('https://ici-biot.com/ici/ap/ionic_app/mservice_AA23/read_image_url.php?id='+quick_id);
    data.subscribe(result => {
        result = JSON.stringify(result);
        result = JSON.parse(result);
        if(result==null){
          result = []
        }
        this.imgUrl = result
        this.imgUrl.forEach(element => {
          this.file_array.push(element['url'].split('.')[2])
        });
    },error=>{
      alert("讀取照片有誤!")
      console.log(error)
    });
  }

  //點擊照片放大顯示
  showImage(ev: any,url){
    let popover  = this.popoverCtrl.create(BigimageComponent,{url:url})
    popover.present();
  }

  
}
