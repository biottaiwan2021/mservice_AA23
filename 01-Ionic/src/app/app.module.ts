import { BrowserModule } from '@angular/platform-browser';
import { ErrorHandler, NgModule,CUSTOM_ELEMENTS_SCHEMA } from '@angular/core';
import { IonicApp, IonicErrorHandler, IonicModule } from 'ionic-angular';
import { SplashScreen } from '@ionic-native/splash-screen';
import { StatusBar } from '@ionic-native/status-bar';
import { BrowserAnimationsModule } from '@angular/platform-browser/animations';
import { MyApp } from './app.component';
import { HttpClientModule } from '@angular/common/http';
import { NetworkProvider } from '../providers/network/network';
import { CalendarModule } from 'ion2-calendar'
import { AutoCompleteModule } from 'ionic2-auto-complete'
import { AutocompleteProvider } from '../providers/autocomplete/autocomplete';
import { IonicImageLoader } from 'ionic-image-loader';
import { IonicStepperModule } from 'ionic-stepper';
import { NoopAnimationsModule } from '@angular/platform-browser/animations';
import { PopoverComponent } from '../components/popover/popover'
import { RegisterPage } from '../pages/register/register'
import { Forget1Page } from '../pages/forget1/forget1'
import { LoginJudgeProvider } from '../providers/login-judge/login-judge';
import { NgIdleKeepaliveModule } from '@ng-idle/keepalive'; // this includes the core NgIdleModule but includes keepalive providers for easy wireup
import { MomentModule } from 'angular2-moment'; // optional, provides moment-style pipes for date formatting
import { HttpModule } from '@angular/http';
import { BigimageComponent } from '../components/bigimage/bigimage';
import { MaintainPage } from '../pages/maintain/maintain';
import { MaintainPageModule } from '../pages/maintain/maintain.module';
import { RepairhistoryPage } from '../pages/repairhistory/repairhistory';
import { RepairhistoryPageModule } from '../pages/repairhistory/repairhistory.module';
import { AdjustSecretPageModule } from '../pages/adjust-secret/adjust-secret.module';
import { AdjustSecretPage } from '../pages/adjust-secret/adjust-secret';
@NgModule({
  declarations: [
    MyApp,
    RegisterPage,
    PopoverComponent,
    Forget1Page,
    BigimageComponent,
  ],
  imports: [
    BrowserModule,
    HttpClientModule,
    CalendarModule,
    NoopAnimationsModule,
    BrowserAnimationsModule,
    AutoCompleteModule,
    IonicStepperModule,
    IonicImageLoader.forRoot(),
    IonicModule.forRoot(MyApp),
    NgIdleKeepaliveModule.forRoot(),
    MomentModule,
    MaintainPageModule,
    RepairhistoryPageModule,
    AdjustSecretPageModule,
  ],
  bootstrap: [IonicApp],
  entryComponents: [
    MyApp,
    PopoverComponent,
    RegisterPage,
    Forget1Page,
    BigimageComponent,
    MaintainPage,
    RepairhistoryPage,
    AdjustSecretPage,
  ],
  providers: [
    StatusBar,
    SplashScreen,
    {provide: ErrorHandler, useClass: IonicErrorHandler},
    NetworkProvider,
    AutocompleteProvider,
    LoginJudgeProvider,
    
  ],schemas:[
    CUSTOM_ELEMENTS_SCHEMA
  ]
})
export class AppModule {}
