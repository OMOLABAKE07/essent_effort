<template>
  <!-- <div class="app-footer">
        <div class="app-footer__inner">
            <div class="app-footer-left">
                <FooterDots/>
            </div>
            <div class="app-footer-right">
                <FooterMenu/>
            </div>
        </div>
    </div> -->
  <div class="app-footer">
    <div
      class="app-footer__inner"
      style="background: rgba(255, 255, 255, 0.45)"
    >
        <div class="floating-helpdesk">
            <a href="https://helpdesk.edutams.net" title="helpdesk" target="blank"><div class="floating-helpdesk-button">
                <img src="https://www.freeiconspng.com/thumbs/help-desk-icon/helpdesk-icon-6.png" alt="">
            </div></a>
        </div>
      <div id="WAButton"></div>
      <br />
      <div class="app-footer-right">
        <p style="margin: auto; display:inline;">Powered by &nbsp; &nbsp; &nbsp;</p>
        <!-- <img :src="'/images/tams-logo-png.png'"  alt /> -->
        <a href="https://edutams.net" target="tabs">
          <img
            :src="'/images/tams@2x.png'"
            alt
            style="height: 40px"
          />
        </a>
      </div>
    </div>
  </div>
</template>

<script>
import FooterDots from "./Footer/FooterDots";
import FooterMenu from "./Footer/FooterMenu";

import { library } from "@fortawesome/fontawesome-svg-core";
import { faEllipsisV } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faEllipsisV);
export default {
  name: "Footer",
  components: {
    FooterDots,
    FooterMenu,
  },

  props (){
    toggleFooter = Boolean
  },
  mounted() {
  },
};
</script>
<style scoped>

.app-footer{
  width: 79.3%;
  height: auto !important;
  position: fixed;
  bottom: 0px;
  z-index: 10 !important;
  background-color:lightgrey !important;
}
.app-footer .app-footer__inner {
    padding: 0 !important;
    height: 40px;
}

.floating-helpdesk {
    position: fixed;
    left: auto;
    right: 15px;
    bottom: 55px !important;
    font-size: 14px;
    transition: bottom .2s;
}

.floating-helpdesk .floating-helpdesk-button {
    position: relative;
    border-radius: 50%;
    box-shadow: 1px 1px 4px rgb(60 60 60 / 40%);
    transition: box-shadow .2s;
    cursor: pointer;
    overflow: hidden;
    width: 50px;
    height: 50px;
    background-color: #414042;
}

.floating-helpdesk .floating-helpdesk-button img {
    position: absolute;
    width: 100%;
    height: auto;
    object-fit: cover;
    top: 50%;
    left: 50%;
    transform: translate3d(-50%,-50%,0);
    border-radius: 50%;
}

@media (max-width: 991.98px){
  .app-footer .app-footer__inner .app-footer-right {
      display: block !important;
  }
  .app-footer{
    height: 40px !important;
    width: 96.8%;
    position: fixed !important;
    bottom: 0px;
    z-index: 10 !important;
    background-color:lightgrey !important;
  }
}
</style>
