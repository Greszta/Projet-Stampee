class Application {
  #conteneurHTML;

  constructor() {
    this.#conteneurHTML = document.querySelector("[data-catalogue]");
    console.log("homsse");
  }

  get conteneurHTML() {
    return this.#conteneurHTML;
  }
}

export default Application;
