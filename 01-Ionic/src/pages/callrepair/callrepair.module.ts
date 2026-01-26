import { NgModule,CUSTOM_ELEMENTS_SCHEMA } from '@angular/core';
import { IonicPageModule } from 'ionic-angular';
import { CallrepairPage } from './callrepair';

@NgModule({
  declarations: [
    CallrepairPage,
  ],
  imports: [
    IonicPageModule.forChild(CallrepairPage),
  ],schemas:[
    CUSTOM_ELEMENTS_SCHEMA
  ]
})
export class CallrepairPageModule {}
