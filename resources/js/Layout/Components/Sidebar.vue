<template>
  <div
    :class="sidebarbg"
    class="app-sidebar sidebar-shadow"
    @mouseover="toggleSidebarHover('add', 'closed-sidebar-open')"
    @mouseleave="toggleSidebarHover('remove', 'closed-sidebar-open')"
  >
    <div class="app-header__logo">
      <img :src="'/images/ministry_logo1.png'" alt style="height: 40px" />
      <!-- <div class="logo-src"/> -->

      <div class="header__pane ml-auto">
        <button
          type="button"
          class="hamburger close-sidebar-btn hamburger--elastic"
          v-bind:class="{ 'is-active': isOpen }"
          @click="toggleBodyClass('closed-sidebar')"
        >
          <span class="hamburger-box">
            <span class="hamburger-inner"></span>
          </span>
        </button>
      </div>
    </div>
    <div class="app-sidebar-content">
      <VuePerfectScrollbar class="app-sidebar-scroll">
        <sidebar-menu
          showOneChild
          :menu="menu.data || []"
          @item-click="onItemClick"
        />
      </VuePerfectScrollbar>
    </div>
  </div>
</template>

<script>
import { SidebarMenu } from "vue-sidebar-menu";
import VuePerfectScrollbar from "vue-perfect-scrollbar";

export default {
  components: {
    SidebarMenu,
    VuePerfectScrollbar,
  },
  props: {
    menu: {},
  },
  data() {
    return {
      isOpen: false,
      sidebarActive: false,
      collapsed: true,
      menu: {},
      windowWidth: 0,
    };
  },
  props: {
    sidebarbg: String,
  },
  methods: {
    onItemClick(event, item, node) {
      if (item.to) {
        eventBus.$emit("appSidebarClose");
        return this.$inertia.visit(this.route(item.to));
      }
      return false;
    },
    // onItemClick(event, item, node) {
    //   if (item.to) {
    //     this.$inertia.visit(item.to);
    //   }
    // },
    toggleBodyClass(className) {
      const el = document.body;
      this.isOpen = !this.isOpen;
      this.$emit('toggled', this.isOpen);
      if (this.isOpen) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
      }
    },
    toggleSidebarHover(add, className) {
      const el = document.body;
      this.sidebarActive = !this.sidebarActive;

      this.windowWidth = document.documentElement.clientWidth;

      if (this.windowWidth > "992") {
        if (add === "add") {
          el.classList.add(className);
        } else {
          el.classList.remove(className);
        }
      }
    },
    getWindowWidth() {
      const el = document.body;

      this.windowWidth = document.documentElement.clientWidth;

      if (this.windowWidth < "1350") {
        el.classList.add("closed-sidebar", "closed-sidebar-md");
      } else {
        el.classList.remove("closed-sidebar", "closed-sidebar-md");
      }
    },
    getMenu() {
      axios
        .get(route("menu"))
        .then((res) => {
          this.menu = res.data;
          this.loading = false;
        })
        .catch((err) => {});
    },
  },
  mounted() {
    this.$nextTick(function () {
      window.addEventListener("resize", this.getWindowWidth);

      //Init
      this.getWindowWidth();
      this.getMenu();
    });
  },

  beforeDestroy() {
    window.removeEventListener("resize", this.getWindowWidth);
  },
};
</script>
