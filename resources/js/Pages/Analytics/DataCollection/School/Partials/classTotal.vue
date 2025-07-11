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
import VueElementLoading from 'vue-element-loading'
import VueMask from 'v-mask'
import toastr from 'toastr'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/Layout/Components/Pagination";


export default {
  props: ['currentClass'],
// props:[
//     'my_modal','searchResult','searchFilter','searchType'
// ],
  components: {
    VueMask,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination
  },
  data() {
    return {
    loading: false,
    users:'',
    my_modal: Object,
    filters:{},
    downloadData:{},
    downloadLoading:false
   
    }
  },

  methods: {
      closeMe(){
          this.my_modal.hide("show_data");
      },
      getNextPage(k){
          this.get_student_details(k)
      },
      get_student_details(url = false){
        this.downloadLoading = true;
        this.filters.lga_id = "none";
        this.filters.class_id = this.currentClass.class_id;
        this.filters.gender = 'total';
        this.filters.session_term_id = this.$page.props.active_session.id;
      //   this.filters.lga_id = this.lga_id;
        
        let uri = url ? url : "/datacollection/admin/student/get_school_student_details";
        axios({
          url: uri,
          method: 'post',
          data: {
              filters: this.filters,
          },
        })
        .then((res) => {
          this.downloadData = res.data.details
          this.downloadExcel()
        })
        .catch((err) => {})
        .finally(() => {
          this.downloadLoading = false;
        });
      },
      downloadExcel(url = false){
      //   this.downloadLoading = true;
        this.filters.lga_id = "none";
        this.filters.class_id = this.currentClass.class_id;
        this.filters.gender = 'total';
        this.filters.downloadData = this.downloadData.data
        this.filters.session_term_id = this.$page.props.active_session.id;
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
        // })
      },
  },

  

  created(){
    
  },

  mounted() {
      // console.log()
      this.get_student_details()
  },
}
</script>
  
<style>
      
  </style>
  