<style>
    .forum-page { background: #f3f5f4; padding: 42px 0 64px; }
    .forum-shell { max-width: 900px; margin: 0 auto; padding: 0 20px; }
    .forum-heading { border-bottom: 1px solid #d9dfdc; padding: 0 0 24px; margin-bottom: 24px; }
    .forum-kicker { color: #ad2029; font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .forum-heading h1 { color: #172a28; font-size: clamp(28px, 4vw, 38px); line-height: 1.12; margin: 8px 0; }
    .forum-heading p { color: #62716e; margin: 0; }
    .forum-composer, .forum-post, .forum-login-callout { background: #fff; border: 1px solid #dce3df; border-radius: 8px; }
    .forum-composer { display: flex; align-items: center; gap: 14px; padding: 16px; margin-bottom: 18px; }
    .forum-composer-trigger { flex: 1; min-height: 46px; border: 1px solid #dce3df; background: #f8faf9; border-radius: 6px; padding: 0 15px; color: #62716e; text-align: left; cursor: pointer; }
    .forum-composer-trigger:hover { border-color: #ad2029; }
    .forum-plus { width: 44px; height: 44px; border: 0; border-radius: 6px; color: white; background: #ad2029; font-size: 25px; cursor: pointer; }
    .forum-login-callout { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 20px; margin-bottom: 18px; }
    .forum-login-callout strong { color: #172a28; }
    .forum-login-callout p { color: #62716e; margin: 3px 0 0; font-size: 14px; }
    .forum-button { display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 5px; padding: 10px 15px; color: white; background: #ad2029; font-weight: 700; text-decoration: none; cursor: pointer; }
    .forum-post { margin-bottom: 16px; overflow: hidden; }
    .forum-post-head { display: flex; align-items: center; gap: 12px; padding: 18px 20px 12px; }
    .forum-post-author-block { flex: 1; min-width: 0; }
    .forum-menu { position: relative; flex: 0 0 auto; }
    .forum-menu-trigger { width: 34px; height: 34px; display: grid; place-items: center; border: 0; border-radius: 50%; background: transparent; color: #60706b; font-size: 23px; line-height: 1; cursor: pointer; }
    .forum-menu-trigger:hover, .forum-menu-trigger[aria-expanded="true"] { background: #f0f3f1; color: #172a28; }
    .forum-menu-popover { position: absolute; z-index: 30; top: calc(100% + 3px); right: 0; min-width: 150px; padding: 5px; border: 1px solid #dce3df; border-radius: 6px; background: #fff; box-shadow: 0 8px 24px rgba(23, 42, 40, .16); }
    .forum-menu-popover[hidden] { display: none; }
    .forum-menu-popover form { margin: 0; }
    .forum-menu-item { width: 100%; display: block; border: 0; border-radius: 4px; padding: 9px 11px; background: transparent; color: #293936; text-align: left; font: inherit; font-size: 13px; cursor: pointer; white-space: nowrap; }
    .forum-menu-item:hover { background: #f3f5f4; }
    .forum-menu-item.is-danger { color: #ad2029; }
    .forum-avatar { width: 42px; height: 42px; flex: 0 0 42px; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #286458; font-weight: 800; overflow: hidden; }
    .forum-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .forum-author { color: #172a28; font-size: 15px; font-weight: 800; }
    .forum-meta { color: #7a8783; font-size: 12px; margin-top: 3px; }
    .forum-content { color: #293936; padding: 0 20px 16px; line-height: 1.65; white-space: pre-wrap; overflow-wrap: anywhere; }
    .forum-media { display: block; max-width: 100%; max-height: 600px; margin: 0 auto; background: #101615; }
    .forum-counts { display: flex; justify-content: space-between; color: #788580; font-size: 13px; padding: 12px 20px 9px; }
    .forum-actions { display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid #edf0ee; margin: 0 20px; }
    .forum-actions form { display: contents; }
    .forum-action { min-height: 44px; display: flex; align-items: center; justify-content: center; gap: 7px; border: 0; background: transparent; color: #60706b; font-weight: 700; text-decoration: none; cursor: pointer; }
    .forum-action:hover, .forum-action.is-liked { color: #ad2029; }
    .forum-comments-preview { padding: 0 20px 14px; }
    .forum-comment { color: #41504c; font-size: 14px; line-height: 1.5; margin-top: 9px; }
    .forum-comment strong { color: #23332f; margin-right: 5px; }
    .forum-comment-preview-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .forum-comment-preview-head .forum-menu-trigger { width: 28px; height: 28px; font-size: 20px; }
    .forum-comment-item { padding: 13px 0; border-top: 1px solid #edf0ee; }
    .forum-comment-item:target { background: #fff8f0; }
    .forum-comment-depth-1 { margin-left: 0; }
    .forum-comment-depth-2 { margin-left: 24px; }
    .forum-comment-head { display: flex; align-items: center; gap: 10px; }
    .forum-comment-head .forum-comment-body { flex: 1; }
    .forum-comment-body { min-width: 0; }
    .forum-comment-text { color: #293936; font-size: 14px; line-height: 1.55; white-space: pre-wrap; overflow-wrap: anywhere; margin-top: 5px; }
    .forum-comment-tools { display: flex; align-items: center; gap: 14px; margin: 7px 0 0 50px; }
    .forum-comment-tool { border: 0; padding: 0; background: transparent; color: #697873; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; }
    .forum-comment-tool:hover { color: #ad2029; }
    .forum-reply-toggle { display: block; margin: 8px 0 0 50px; }
    .forum-replies { margin: 8px 0 0 18px; padding-left: 14px; border-left: 2px solid #e6ebe8; }
    .forum-reply-form { margin: 10px 0 0 50px; }
    .forum-reply-context { color: #7a8783; font-size: 12px; margin-bottom: 6px; }
    .forum-reply-form input { width: 100%; border: 1px solid #dce3df; border-radius: 5px; padding: 9px 11px; }
    .forum-reply-form-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 7px; }
    .forum-comment-form { display: flex; gap: 8px; padding: 0 20px 18px; }
    .forum-comment-form input { min-width: 0; flex: 1; border: 1px solid #dce3df; border-radius: 5px; padding: 9px 12px; }
    .forum-comment-form button { border: 0; background: transparent; color: #ad2029; font-weight: 800; cursor: pointer; }
    .forum-empty { background: #fff; border: 1px dashed #c8d1cc; padding: 38px 20px; text-align: center; color: #62716e; border-radius: 8px; }
    .forum-modal[hidden] { display: none; }
    .forum-modal { position: fixed; z-index: 2000; inset: 0; display: grid; place-items: center; padding: 18px; background: rgba(14, 27, 24, .58); }
    .forum-modal-panel { width: min(100%, 560px); max-height: 90vh; overflow: auto; background: #fff; border-radius: 8px; box-shadow: 0 24px 70px rgba(0,0,0,.24); }
    .forum-modal-head { display: flex; justify-content: space-between; align-items: center; padding: 18px 22px; border-bottom: 1px solid #e6ebe8; }
    .forum-modal-head h2 { margin: 0; color: #172a28; font-size: 20px; }
    .forum-modal-close { border: 0; background: transparent; font-size: 25px; cursor: pointer; color: #62716e; }
    .forum-modal-body { padding: 20px 22px 22px; }
    .forum-modal-body textarea { display: block; width: 100%; min-height: 170px; resize: vertical; border: 1px solid #dce3df; border-radius: 5px; padding: 13px; font: inherit; }
    .forum-upload-row { display: flex; gap: 10px; margin: 14px 0; }
    .forum-upload-label { position: relative; display: inline-flex; border: 1px solid #dce3df; border-radius: 5px; padding: 9px 12px; color: #40514c; cursor: pointer; }
    .forum-upload-label input { position: absolute; width: 1px; height: 1px; opacity: 0; }
    .forum-file-name { min-height: 20px; color: #7a8783; font-size: 13px; margin-bottom: 12px; }
    .forum-form-error { color: #ad2029; font-size: 13px; margin-bottom: 12px; }
    .forum-pagination { margin-top: 24px; }
    @media (max-width: 600px) {
        .forum-page { padding: 28px 0 42px; }
        .forum-shell { padding: 0 12px; }
        .forum-login-callout { align-items: flex-start; flex-direction: column; }
        .forum-post-head { padding-left: 15px; padding-right: 15px; }
        .forum-content { padding-left: 15px; padding-right: 15px; }
        .forum-counts, .forum-comments-preview { padding-left: 15px; padding-right: 15px; }
        .forum-actions { margin: 0 15px; }
        .forum-comment-form { padding-left: 15px; padding-right: 15px; }
        .forum-replies { margin-left: 12px; padding-left: 10px; }
        .forum-comment-depth-1 { margin-left: 0; }
        .forum-comment-depth-2 { margin-left: 14px; }
        .forum-comment-tools, .forum-reply-toggle, .forum-reply-form { margin-left: 40px; }
    }
</style>