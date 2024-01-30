

<template>
    <div class="main-card card">
        
        <VueElementLoading
         :active="loading"
         spinner="line-scale"
         color="var(--primary)"
         text="Running transaction requery..."
         />
         <div class="alert alert-info">
            <p class="h6">

            If you have a Decline Transaction for which account has been debited, 
            click on the Check Status from the Action Menu to auto update your transaction. 
            The status will be automatically updated as APPROVED if the transaction is found successful.
            Otherwise, check with your Bank 

            </p>
        </div>
        <div class="scroll-area-lg">
            <table class="table table-sm table-striped table-bordered table-hover">
                <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Transaction ID</th>
                    <th width="15%">Payment Code</th>
                    <th width="15%">Amount (₦)</th>
                    <th>Transaction Date</th>
                    <th width="15%">Status</th>
                    <th width="5%">Action</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="(his, index) in history.data" :key="his.id">
                    <td>{{index+1}}</td>
                    <td>{{his.transaction_reference_id}}</td>
                    <td>{{ getPayCode(his.raw_response) }}</td>
                    <td>{{his.amount}}</td>
                    <td>{{his.transaction_date}}</td>
                    <td>
                    <div
                        class="mb-2 mr-2 badge badge-pill "
                        :class="{ 'badge-success': his.status == 'approved',
                        'badge-danger': his.status == 'declined',  'badge-secondary': his.status == 'pending' }"
                    >{{his.status}}</div>
                    </td>
                    <td>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                            <font-awesome-icon icon="th" />
                        </span>
                        <div>
                            <button
                            type="button"
                            v-if="his.status != 'approved' && his.gateway_type == 'bpms'"
                            tabindex="0"
                            class="dropdown-item"
                            @click="checkStatus(his.transaction_reference_id)"
                            >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Check Status</span>
                            </button>
                            <button
                            type="button"
                            v-if="his.status != 'approved' && his.gateway_type == 'creditpay'"
                            tabindex="0"
                            class="dropdown-item"
                            @click="checkStatusAutocredit(his.id)"
                            >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Check Status</span>
                            </button>
                            <a
                            type="a"
                            v-if="his.status == 'approved'"
                            tabindex="0"
                            class="dropdown-item"
                            :href="'../client/ce/print_receipt/'+his.transaction_reference_id"
                            >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Print Receipt</span>
                            </a>
                        </div>
                        </b-dropdown>
                    </div>
                    </td>
                </tr>
                </tbody>
            </table>
            <div class="">
                <pagination :links="history.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
        </div>
                
   </div>
 </template>
 <script>
    import VueElementLoading from "vue-element-loading";
    import toastr from "toastr";
    import Pagination from "@/Layout/Components/Pagination";
    import { library } from "@fortawesome/fontawesome-svg-core";

    import {
    faAngleDown,
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleUp,
    faTh,
    faQrcode,
    faArrowLeft,
    faArrowRight,
    faEdit,
    } from "@fortawesome/free-solid-svg-icons";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
    library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faEdit,  faTrashAlt,
  faCheck,
  faTh,
  faCalendarAlt,
  faQrcode);
    
    export default {
        components:{
            VueElementLoading,'font-awesome-icon': FontAwesomeIcon,Pagination
        },
        props:['my_modal', 'admission_id'],

        data(){
            return {
                loading:false,
                loading: false,
                history: {},
                currentLink:false,
            }
        },
        
        methods:{
            
            getNextPage(k) {
                this.currentLink =k;
                this.fetchPayHistory( this.currentLink)
    
            },
            fetchPayHistory(url=false){
                this.loading = true;
                let uri = url?  url : route("admission.transfer_placement.transactions.fetch_all_payment_history")
                axios
                .post(uri, {admission_id: this.admission_id})
                .then((res) => {
                    this.history = res.data.history;
                })
                .catch((err) => {
                this.$swal("Error", "Network Issue.Pls try again ", "error");
                })
                .finally(() => {
                this.loading = false;
                });
            },
    
            checkStatusAutocredit (data){
                this.loading = true;
                axios.post('/admission/transfer_placement/transactions/pay/callback-autocredit', {request_id:data, modal_histories: true})
                .then(res=>{
                    this.fetchPayHistory(this.currentLink);
                }).catch(err=>{

                })
                .finally(() => {
                    this.loading = false;
                });
            },
            getPayCode(response){
                if(response && response.status){
                    return response.payment_code;
                }
                return null
            },
            closeMe(){
                this.my_modal.hide("transaction_history");
            },
        },
        mounted(){
    
            this.fetchPayHistory();

        }
    }
 </script>
    
<style>
    .tyle {
        height:18px !important;
        width:18px !important;
    }
    .b {
        font-size: 18px !important;
    }
</style>