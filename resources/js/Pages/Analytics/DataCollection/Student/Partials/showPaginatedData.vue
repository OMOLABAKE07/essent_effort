<template>
    <div>
      <div>
            <div class="alert alert-info" style="font-size: 18px">
              <p class="mb-0">
                
                  If the data you are trying to download is large (more than 1000), it will be divided into batches of 1000 records per download to prevent 
                  network failure or breakage. 
              </p>
              <p>
                <strong> Note: </strong> 
                The first batch (1000 records) is being downloaded by default.
              </p>
              <strong>
                Please CLICK on the paginated buttons below to download the different batches.
              </strong>
            </div>
        </div>
        <div> 
          <VueElementLoading :active="downloadLoading" spinner="line-scale" color="var(--primary)" text="Downloading. Please, wait..."/>

            <div class="pagination_style">
              <pagination class="pagination_style" :links="downloadData.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
        </div>
    </div>
  </template>
  
  <script>
  import VueElementLoading from "vue-element-loading";
  import Pagination from "@/Layout/Components/Pagination";
  
  export default {
      components:{
          VueElementLoading,
          Pagination
      },
      props:['gender', 'id','session', 'lga_id', 'sch_category','sch_type'],
      data(){
          return {
            downloadLoading:false,
            downloadData:'',
            filters:{}
          }
      },
      
      methods:{
        closeMe(){
            this.my_modal.hide("show_data");
        },
        getNextPage(k){
            this.get_student_details(k)
        },
        get_student_details(url = false){
          this.downloadLoading = true;
          this.filters.lga_id = null;
          this.filters.class_id = this.id;
          this.filters.gender = this.gender;
          this.filters.session_term_id = this.session;
          this.filters.lga_id = this.lga_id;
          this.filters.sch_category = this.sch_category;
          this.filters.sch_type = this.sch_type;
          
          let uri = url ? url : "/datacollection/admin/student/get_student_details";
          axios({
            url: uri,
            method: 'post',
            data: {
                filters: this.filters,
            },
          })
          .then((res) => {
            // console.log(res.data.details)
            this.downloadData = res.data.details
            this.downloadExcel()
          })
          .catch((err) => {})
          .finally(() => {
            // this.downloadLoading = false;
          });
        },
        downloadExcel(url = false){
          this.downloadLoading = true;
          this.filters.lga_id = null;
          this.filters.class_id = this.id;
          this.filters.gender = this.gender;
          this.filters.session_term_id = this.session;
          this.filters.downloadData = this.downloadData.data;
          this.filters.lga_id = this.lga_id;
          this.filters.sch_category = this.sch_category;
          let uri = url ? url : "/datacollection/admin/student/download_student_details";
          // return console.log(uri);
          axios({
            url: uri,
            method: 'post',
            data: {
                filters: this.filters,
            },
            responseType: 'blob',
          })
          .then(res => {
            var fileURL = window.URL.createObjectURL(new Blob([res.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', 'student_details.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
            this.downloadLoading = false;
          })

          
          // axios
          // .post(uri, {filters: this.filters})
          // .then((res) => {
          //   var fileURL = window.URL.createObjectURL(new Blob([res.data]));
          //   var fileLink = document.createElement('a');

          //   fileLink.href = fileURL;
          //   fileLink.setAttribute('download', 'student_details.xlsx');
          //   document.body.appendChild(fileLink);

          //   fileLink.click();
          //   this.downloadLoading = false;
          // })
        },
          
          
      },
  
      mounted(){
        this.get_student_details()
      }
      
  }
  </script>
  
  
  <style scoped>
  .pointer{
    vertical-align: middle !important;
  }
  @media (min-width: 925px) and (max-width: 2080px) {
  
    .page-item.active .page-link {
        z-index: 1 !important;
        color: #fff !important;
        background-color: 7db117 !important;
        border-color: 7db117 !important;
        z-index: 1 !important;
        width: 61px !important;
        border-radius: 10px !important;
        text-align: center !important;
        border-color: #7db117 !important;
    }
    .page-item:last-child .page-link {
        border-top-right-radius: .25rem !important;
        border-bottom-right-radius: .25rem !important;
        width: 61px !important;
    }

    .page-item.active .page-link {
        z-index: 1 !important;
        color: #fff !important;
        background-color: #7db117 !important;
        border-color: #7db117 !important;
        width: 61px !important;
    }
    .pagination-sm .page-item:last-child .page-link {
        border-top-right-radius: .2rem !important;
        border-bottom-right-radius: .2rem !important;
        width: 61px !important;
        overflow-x:auto !important; 
    }
    .pagination li a {
      position: relative !important;
      display: block !important;
      padding: 0.5rem 0.75rem !important;
      margin-left: -1px !important;
      line-height: 1.25 !important;
      color: #7db117 !important;
      background-color: #fff !important;
      border: 1px solid #dee2e6 !important;
      width: 61px !important;
      text-align: center !important;
      border-radius: 10px !important;
    }
    .pagination:hover li:hover a:hover {
      background-color: #b5f13bd2 !important;
    }
    .pagination_style{
      overflow-x:auto !important; 
    }
    .pagination-sm .page-link {
      padding: .25rem .5rem;
      font-size: .99rem;
      line-height: 1.5;
      overflow-x:auto !important; 
    }
  
  }
    
 
  </style>