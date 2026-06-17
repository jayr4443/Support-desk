class AjaxManager {
  constructor(baseUrl = "") {
    this.baseUrl = baseUrl;
  }

  /**
   * Send AJAX request
   * @param {Object} options
   * options = {
   *   url: string (required),
   *   method: string ("POST" by default),
   *   data: object or FormData,
   *   processData: boolean (default true, set false for FormData),
   *   contentType: string (default "application/x-www-form-urlencoded; charset=UTF-8"),
   *   onSuccess: function(response),
   *   onError: function(xhr, status, error)
   * }
   */
  request(options) {
    if (!options.url) {
      console.error("AJAX URL is required.");
      return;
    }

    $.ajax({
      type: options.method || "POST",
      url: this.baseUrl + options.url,
      data: options.data || {},
      processData:
        options.processData !== undefined ? options.processData : true,
      contentType:
        options.contentType !== undefined
          ? options.contentType
          : "application/x-www-form-urlencoded; charset=UTF-8",
      dataType: "json",
    })
      .done((response) => {
        if (typeof options.onSuccess === "function") {
          options.onSuccess(response);
        }
      })
      .fail((xhr, status, error) => {
        if (typeof options.onError === "function") {
          options.onError(xhr, status, error);
        } else {
          console.error("AJAX Error:", status, error);
        }
      });
  }

  /**
   * Shortcut for POST requests
   */
  post(url, data, onSuccess, onError) {
    this.request({
      url: url,
      method: "POST",
      data: data,
      onSuccess: onSuccess,
      onError: onError,
    });
  }

  /**
   * Shortcut for GET requests
   */
  get(url, data, onSuccess, onError) {
    this.request({
      url: url,
      method: "GET",
      data: data,
      onSuccess: onSuccess,
      onError: onError,
    });
  }
}
